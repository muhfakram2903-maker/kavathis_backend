<?php

namespace App\Services\Room;

use App\Repositories\Interfaces\RoomRepositoryInterface;
use App\Models\RoomImage;
use Illuminate\Support\Facades\Storage;

class RoomService
{
    protected $roomRepository;

    public function __construct(RoomRepositoryInterface $roomRepository)
    {
        $this->roomRepository = $roomRepository;
    }

    public function getRooms(int $hotelId, array $filters, int $perPage)
    {
        return $this->roomRepository->getAll($hotelId, $filters, $perPage);
    }

    public function getRoomDetails(int $id)
    {
        return $this->roomRepository->getById($id);
    }

    public function createRoom(array $data, array $facilities = [])
    {
        $room = $this->roomRepository->create($data);
        
        if (!empty($facilities)) {
            $this->roomRepository->syncFacilities($room->id, $facilities);
        }

        return $room;
    }

    public function updateRoom(int $id, array $data, array $facilities = [])
    {
        $room = $this->roomRepository->update($id, $data);
        
        if (isset($facilities) && is_array($facilities)) {
            $this->roomRepository->syncFacilities($id, $facilities);
        }

        return $room;
    }

    public function deleteRoom(int $id)
    {
        return $this->roomRepository->delete($id);
    }

    public function uploadImage(int $roomId, $file, bool $isPrimary = false)
    {
        $path = $file->store('rooms', 'public');
        
        return RoomImage::create([
            'room_id' => $roomId,
            'image_url' => Storage::url($path),
            'is_primary' => $isPrimary,
        ]);
    }
}
