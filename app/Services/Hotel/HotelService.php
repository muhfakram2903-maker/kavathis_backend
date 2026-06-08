<?php

namespace App\Services\Hotel;

use App\Repositories\Interfaces\HotelRepositoryInterface;
use App\Models\HotelImage;
use Illuminate\Support\Facades\Storage;

class HotelService
{
    protected $hotelRepository;

    public function __construct(HotelRepositoryInterface $hotelRepository)
    {
        $this->hotelRepository = $hotelRepository;
    }

    public function getHotels(array $filters, int $perPage)
    {
        return $this->hotelRepository->getAll($filters, $perPage);
    }

    public function getHotelDetails(int $id)
    {
        return $this->hotelRepository->getById($id);
    }

    public function createHotel(array $data, array $facilities = [])
    {
        $hotel = $this->hotelRepository->create($data);
        
        if (!empty($facilities)) {
            $this->hotelRepository->syncFacilities($hotel->id, $facilities);
        }

        return $hotel;
    }

    public function updateHotel(int $id, array $data, array $facilities = [])
    {
        $hotel = $this->hotelRepository->update($id, $data);
        
        if (isset($facilities) && is_array($facilities)) {
            $this->hotelRepository->syncFacilities($id, $facilities);
        }

        return $hotel;
    }

    public function deleteHotel(int $id)
    {
        return $this->hotelRepository->delete($id);
    }

    public function uploadImage(int $hotelId, $file, bool $isPrimary = false)
    {
        $path = $file->store('hotels', 'public');
        
        return HotelImage::create([
            'hotel_id' => $hotelId,
            'image_url' => Storage::url($path),
            'is_primary' => $isPrimary,
        ]);
    }
}
