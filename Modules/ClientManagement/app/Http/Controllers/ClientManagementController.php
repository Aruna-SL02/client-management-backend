<?php

namespace Modules\ClientManagement\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\ClientManagement\app\Http\Requests\StoreClientRequest;
use Modules\ClientManagement\app\Http\Requests\UpdateClientRequest;
use Modules\ClientManagement\app\Repositories\ClientInterface;

/**
 * Handles HTTP API requests for Client Management.
 */
class ClientManagementController extends Controller
{
    public function __construct(
        protected ClientInterface $clientRepository
    ) {}

    /**
     * View all clients (used for table view and client reports).
     */
    public function index(): JsonResponse
    {
        $clients = $this->clientRepository->getAllClients();

        return response()->json([
            'status' => true,
            'data'   => $clients,
        ], 200);
    }

    /**
     * Store a newly created client.
     */
    public function store(StoreClientRequest $request): JsonResponse
    {
        $client = $this->clientRepository->storeClient($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Client added successfully.',
            'data'    => $client,
        ], 201);
    }

    /**
     * Display a single client by ID.
     */
    public function show(int $id): JsonResponse
    {
        $client = $this->clientRepository->getClientById($id);

        return response()->json([
            'status' => true,
            'data'   => $client,
        ], 200);
    }

    /**
     * Update an existing client's phone, address, and project budget.
     */
    public function update(UpdateClientRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $id        = (int) $validated['id'];

        unset($validated['id']);

        $client = $this->clientRepository->updateClient($id, $validated);

        return response()->json([
            'status'  => true,
            'message' => 'Client updated successfully.',
            'data'    => $client,
        ], 200);
    }

    /**
     * Remove a client from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->clientRepository->deleteClient($id);

        return response()->json([
            'status'  => true,
            'message' => 'Client deleted successfully.',
        ], 200);
    }

    /**
     * Search clients by phone number.
     */
    public function search(Request $request): JsonResponse
    {
        $phone = trim((string) $request->query('phone', ''));

        $clients = $phone !== ''
            ? $this->clientRepository->searchClientByPhone($phone)
            : $this->clientRepository->getAllClients();

        return response()->json([
            'status' => true,
            'data'   => $clients,
        ], 200);
    }
}