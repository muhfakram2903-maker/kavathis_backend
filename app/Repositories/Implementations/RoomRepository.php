<?php

namespace App\Repositories\Implementations;

use App\Models\Room;
use App\Repositories\Interfaces\RoomRepositoryInterface;
use Illuminate\Support\Str;

class RoomRepository implements RoomRepositoryInterface
{
    public function getAll(int $hotelId, array $filters = [], int $perPage = 10)
    {
        return Room::query()
            ->where('hotel_id', $hotelId)
            ->with(['images', 'facilities'])
            ->when(isset($filters['type']), function ($q) use ($filters) {
                $q->where('type', $filters['type']);
            })
            ->when(isset($filters['is_active']), function ($q) use ($filters) {
                $q->where('is_active', $filters['is_active']);
            })
            ->paginate($perPage);
    }

    public function getById(int $id)
    {
        return Room::with(['images', 'facilities', 'hotel'])->findOrFail($id);
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }
        return Room::create($data);
    }

    public function update(int $id, array $data)
    {
        $room = Room::findOrFail($id);
        if (isset($data['name']) && $room->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }
        $room->update($data);
        return $room;
    }

    public function delete(int $id)
    {
        $room = Room::findOrFail($id);
        return $room->delete();
    }

    public function syncFacilities(int $roomId, array $facilities)
    {
        $room = Room::findOrFail($roomId);
        $room->facilities()->sync($facilities);
    }
}
