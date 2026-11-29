<?php

namespace Modules\ClientManagement\app\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\ClientManagement\app\Models\Client;

/**
 * Concrete Repository Implementation for Client Management.
 */
class ClientImplementation implements ClientInterface
{
    /**
     * Inject the Client model via constructor dependency injection.
     */
    public function __construct(
        protected Client $model
    ) {}

    /**
     * Retrieve all clients for listing and reporting.
     */
    public function getAllClients(): Collection
    {
        return $this->model->latest()->get();
    }

    /**
     * Find a single client by ID or fail with 404.
     */
    public function getClientById(int $id): Client
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Create a new client with auto-calculated financials.
     */
    public function storeClient(array $data): Client
    {
        $financials = $this->calculateFinancials(
            (float) $data['project_budget'],
            $data['employee_count'] ?? null
        );

        return $this->model->create(array_merge($data, $financials));
    }

    /**
     * Update client phone, address, and project budget, then recalculate financials.
     */
    public function updateClient(int $id, array $data): Client
    {
        $client = $this->getClientById($id);

        $financials = $this->calculateFinancials(
            (float) $data['project_budget'],
            $client->employee_count
        );

        $client->update(array_merge($data, $financials));

        return $client->fresh();
    }

    /**
     * Delete a client record by ID.
     */
    public function deleteClient(int $id): bool
    {
        $client = $this->getClientById($id);

        return (bool) $client->delete();
    }

    /**
     * Search clients by phone number (supports partial or exact matches).
     */
    public function searchClientByPhone(string $phone): Collection
    {
        return $this->model
            ->where('phone', 'LIKE', "%{$phone}%")
            ->latest()
            ->get();
    }

    /**
     * Calculate Service Charge, Discount Value, and Final Project Value.
     *
     * @return array<string, float>
     */
    private function calculateFinancials(float $projectBudget, ?int $employeeCount): array
    {
        $serviceCharge = $this->calculateServiceCharge($projectBudget);
        $discountValue = $this->calculateDiscountValue($projectBudget, $employeeCount);
        $finalValue    = $projectBudget + $serviceCharge - $discountValue;

        return [
            'service_charge'      => round($serviceCharge, 2),
            'discount_value'      => round($discountValue, 2),
            'final_project_value' => round($finalValue, 2),
        ];
    }

    /**
     * Service Charge rules based on Project Budget:
     * >= 1,000,000 => 10% | >= 500,000 => 5% | < 500,000 => 2%
     */
    private function calculateServiceCharge(float $budget): float
    {
        if ($budget >= 1_000_000) {
            return $budget * 0.10;
        }

        if ($budget >= 500_000) {
            return $budget * 0.05;
        }

        return $budget * 0.02;
    }

    /**
     * Discount Value rules based on company employee count:
     * > 100 employees => 5% | < 100 employees => 2% | Otherwise => 0
     */
    private function calculateDiscountValue(float $budget, ?int $employeeCount): float
    {
        if ($employeeCount === null || $employeeCount <= 0) {
            return 0.0;
        }

        if ($employeeCount > 100) {
            return $budget * 0.05;
        }

        if ($employeeCount < 100) {
            return $budget * 0.02;
        }

        // Exactly 100 employees falls under "Otherwise Discount = 0"
        return 0.0;
    }
}