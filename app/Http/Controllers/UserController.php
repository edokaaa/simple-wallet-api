<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function getUser(Request $request, User $user)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $user,
                'message' => 'User fetched successfully'
            ], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
    public function getAllUsers(Request $request)
    {
        try {
            $users = $this->userService->getAllUsers();

            return response()->json([
                'success' => true,
                'data' => $users,
                'message' => 'Users fetch successfully'
            ], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
