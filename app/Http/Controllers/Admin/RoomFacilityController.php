<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomFacility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomFacilityController extends Controller
{
    public function index()
    {
        $facilities = RoomFacility::all();
        return $this->successResponse($facilities, 'Room facilities retrieved');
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

        $facility = RoomFacility::create($request->all());

        return $this->successResponse($facility, 'Room facility created successfully', 201);
    }

    public function update(Request $request, $id)
    {
        $facility = RoomFacility::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'icon' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $facility->update($request->all());

        return $this->successResponse($facility, 'Room facility updated successfully');
    }

    public function destroy($id)
    {
        $facility = RoomFacility::findOrFail($id);
        $facility->delete();

        return $this->successResponse([], 'Room facility deleted successfully');
    }
}
