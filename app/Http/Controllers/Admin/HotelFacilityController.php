<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HotelFacility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HotelFacilityController extends Controller
{
    public function index()
    {
        $facilities = HotelFacility::all();
        return $this->successResponse($facilities, 'Hotel facilities retrieved');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $facility = HotelFacility::create($request->all());

        return $this->successResponse($facility, 'Hotel facility created successfully', 201);
    }

    public function update(Request $request, $id)
    {
        $facility = HotelFacility::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'icon' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $facility->update($request->all());

        return $this->successResponse($facility, 'Hotel facility updated successfully');
    }

    public function destroy($id)
    {
        $facility = HotelFacility::findOrFail($id);
        $facility->delete();

        return $this->successResponse([], 'Hotel facility deleted successfully');
    }
}
