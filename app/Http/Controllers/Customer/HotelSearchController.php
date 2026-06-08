<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelSearchController extends Controller
{
    public function index(Request $request)
    {
        $hotels = Hotel::query()
            ->where('is_active', true)
            ->with(['images' => function($q) {
                $q->where('is_primary', true);
            }, 'facilities'])
            ->when($request->search, function($q) use ($request) {
                $q->where(function($query) use ($request) {
                    $query->where('name', 'like', "%{\$request->search}%")
                          ->orWhere('city', 'like', "%{\$request->search}%")
                          ->orWhere('province', 'like', "%{\$request->search}%");
                });
            })
            ->when($request->min_price, function($q) use ($request) {
                $q->whereHas('rooms', function($query) use ($request) {
                    $query->where('price_per_night', '>=', $request->min_price);
                });
            })
            ->when($request->max_price, function($q) use ($request) {
                $q->whereHas('rooms', function($query) use ($request) {
                    $query->where('price_per_night', '<=', $request->max_price);
                });
            })
            ->when($request->rating, function($q) use ($request) {
                $q->where('rating', '>=', $request->rating);
            })
            ->paginate($request->per_page ?? 10);

        return $this->paginationResponse($hotels, 'Hotels retrieved successfully');
    }

    public function show($slug)
    {
        $hotel = Hotel::where('slug', $slug)
            ->where('is_active', true)
            ->with(['images', 'facilities', 'rooms' => function($q) {
                $q->where('is_active', true)->with(['images', 'facilities']);
            }])
            ->first();

        if (!$hotel) {
            return $this->errorResponse('Hotel not found', [], 404);
        }

        return $this->successResponse($hotel, 'Hotel details retrieved');
    }
}
