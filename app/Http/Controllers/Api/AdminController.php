<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    // Admin creates a Clerk account
    public function createClerk(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        try {
            $clerk = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
                'role' => 'ROLE_CLERK',
                'enabled' => true,
            ]);
        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'message' => 'Clerk account could not be created.',
            ], 500);
        }

        return response()->json([
            'message' => 'Clerk account created successfully.',
            'clerk' => $clerk,
        ], 201);
    }
}
