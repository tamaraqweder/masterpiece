<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Search and Filters

        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');


        // Sorting

        $sortBy = $request->input('sortBy', 'created_at');
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortBy, ['name', 'created_at'])) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }


        // Get Users

        $users = User::whereIn('role', ['visitor', 'staff']);


        // Search

        if ($search) {
            $users->where('name', 'like', '%' . $search . '%');
        }


        // Role Filter

        if (in_array($role, ['visitor', 'staff'])) {
            $users->where('role', $role);
        }


        // Status Filter

        if (in_array($status, ['pending', 'active', 'rejected'])) {
            $users->where('status', $status);
        }


        // Sorting and Pagination

        $users = $users
            ->orderBy($sortBy, $sortDirection)
            ->paginate(5)
            ->withQueryString();


        // JSON Response

        return response()->json($users, 200);
    }


    // Delete User

    public function destroy($id)
    {
        $user = User::whereIn('role', ['visitor', 'staff'])
            ->findOrFail($id);

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }
}