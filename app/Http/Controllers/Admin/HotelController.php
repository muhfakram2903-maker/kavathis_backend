<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Hotel\HotelService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    protected $hotelService;

    public function __construct(HotelService $hotelService)
    {
        $this->hotelService = $hotelService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'is_active']);
        $perPage = $request->input('per_page', 10);

        $hotels = $this->hotelService->getHotels($filters, $perPage);

        return $this->paginationResponse($hotels, 'Hotels retrieved successfully');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'zip_code' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_active' => 'boolean',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:hotel_facilities,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $hotel = $this->hotelService->createHotel($request->except('facilities'), $request->facilities ?? []);

        return $this->successResponse($hotel, 'Hotel created successfully', 201);
    }

    public function show($id)
    {
        $hotel = $this->hotelService->getHotelDetails($id);
        return $this->successResponse($hotel, 'Hotel details retrieved');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'address' => 'string',
            'city' => 'string',
            'province' => 'string',
            'zip_code' => 'string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_active' => 'boolean',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:hotel_facilities,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $hotel = $this->hotelService->updateHotel($id, $request->except('facilities'), $request->facilities);

        return $this->successResponse($hotel, 'Hotel updated successfully');
    }

    public function destroy($id)
    {
        $this->hotelService->deleteHotel($id);
        return $this->successResponse([], 'Hotel deleted successfully');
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

        $image = $this->hotelService->uploadImage($id, $request->file('image'), $request->is_primary ?? false);

        return $this->successResponse($image, 'Image uploaded successfully', 201);
    }
}
