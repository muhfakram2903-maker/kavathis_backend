<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, function($q) use ($request) {
                $q->where('name', 'like', "%{\$request->search}%")
                  ->orWhere('email', 'like', "%{\$request->search}%");
            })
            ->when($request->role, function($q) use ($request) {
                $q->where('role', $request->role);
            })
            ->paginate($request->per_page ?? 10);

        return $this->paginationResponse($users, 'Users retrieved successfully');
    }

    public function show($id)
    {
        $user = User::withCount(['bookings', 'reviews'])->find($id);
        
        if (!$user) {
            return $this->errorResponse('User not found', [], 404);
        }

        return $this->successResponse($user, 'User details retrieved');
    }

    public function suspend($id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->errorResponse('User not found', [], 404);
        }

        if ($user->role === 'admin') {
            return $this->errorResponse('Cannot suspend an admin user', [], 403);
        }

        $user->update(['status' => false]);

        return $this->successResponse($user, 'User suspended successfully');
    }

    public function activate($id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->errorResponse('User not found', [], 404);
        }

        $user->update(['status' => true]);

        return $this->successResponse($user, 'User activated successfully');
    }
}
