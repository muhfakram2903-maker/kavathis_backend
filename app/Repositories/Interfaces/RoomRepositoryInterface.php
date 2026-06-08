<?php

namespace App\Repositories\Interfaces;

interface RoomRepositoryInterface
{
    public function getAll(int $hotelId, array $filters = [], int $perPage = 10);
    public function getById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function syncFacilities(int $roomId, array $facilities);
}
