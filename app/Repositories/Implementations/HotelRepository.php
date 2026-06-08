<?php

namespace App\Repositories\Implementations;

use App\Models\Hotel;
use App\Repositories\Interfaces\HotelRepositoryInterface;
use Illuminate\Support\Str;

class HotelRepository implements HotelRepositoryInterface
{
    public function getAll(array $filters = [], int $perPage = 10)
    {
        return Hotel::query()
            ->with(['images', 'facilities'])
            ->when(isset($filters['search']), function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('city', 'like', "%{$filters['search']}%");
            })
            ->when(isset($filters['is_active']), function ($q) use ($filters) {
                $q->where('is_active', $filters['is_active']);
            })
            ->paginate($perPage);
    }

    public function getById(int $id)
    {
        return Hotel::with(['images', 'facilities', 'rooms'])->findOrFail($id);
    }

    public function create(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }
        return Hotel::create($data);
    }

    public function update(int $id, array $data)
    {
        $hotel = Hotel::findOrFail($id);
        if (isset($data['name']) && $hotel->name !== $data['name']) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }
        $hotel->update($data);
        return $hotel;
    }

    public function delete(int $id)
    {
        $hotel = Hotel::findOrFail($id);
        return $hotel->delete();
    }

    public function syncFacilities(int $hotelId, array $facilities)
    {
        $hotel = Hotel::findOrFail($hotelId);
        $hotel->facilities()->sync($facilities);
    }
}
