<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Room\RoomService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    protected $roomService;

    public function __construct(RoomService $roomService)
    {
        $this->roomService = $roomService;
    }

    public function index(Request $request, $hotelId)
    {
        $filters = $request->only(['type', 'is_active']);
        $perPage = $request->input('per_page', 10);

        $rooms = $this->roomService->getRooms($hotelId, $filters, $perPage);

        return $this->paginationResponse($rooms, 'Rooms retrieved successfully');
    }

    public function store(Request $request, $hotelId)
    {
        $data = $request->all();
        $data['hotel_id'] = $hotelId;

        $validator = Validator::make($data, [
            'hotel_id' => 'required|exists:hotels,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity_adults' => 'required|integer|min:1',
            'capacity_children' => 'required|integer|min:0',
            'total_rooms' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:room_facilities,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $room = $this->roomService->createRoom(
            collect($data)->except('facilities')->toArray(), 
            $request->facilities ?? []
        );

        return $this->successResponse($room, 'Room created successfully', 201);
    }

    public function show($id)
    {
        $room = $this->roomService->getRoomDetails($id);
        return $this->successResponse($room, 'Room details retrieved');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'type' => 'string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'numeric|min:0',
            'capacity_adults' => 'integer|min:1',
            'capacity_children' => 'integer|min:0',
            'total_rooms' => 'integer|min:1',
            'is_active' => 'boolean',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:room_facilities,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $room = $this->roomService->updateRoom($id, $request->except('facilities'), $request->facilities);

        return $this->successResponse($room, 'Room updated successfully');
    }

    public function destroy($id)
    {
        $this->roomService->deleteRoom($id);
        return $this->successResponse([], 'Room deleted successfully');
    }

    public function uploadImage(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|max:2048',
            'is_primary' => 'boolean'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $image = $this->roomService->uploadImage($id, $request->file('image'), $request->is_primary ?? false);

        return $this->successResponse($image, 'Image uploaded successfully', 201);
    }
}
