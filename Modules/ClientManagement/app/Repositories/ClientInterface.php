<?php

namespace Modules\ClientManagement\app\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\ClientManagement\app\Models\Client;

/**
 * Contract for Client database operations (Repository Pattern).
 */
interface ClientInterface
{
    public function getAllClients(): Collection;

    public function getClientById(int $id): Client;

    public function storeClient(array $data): Client;

    public function updateClient(int $id, array $data): Client;

    public function deleteClient(int $id): bool;

    public function searchClientByPhone(string $phone): Collection;
}