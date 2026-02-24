<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $users = User::with('wallets')->get();
        
        $usersData = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'wallets' => $user->wallets->map(function ($wallet) {
                    return [
                        'id' => $wallet->id,
                        'name' => $wallet->name,
                        'balance' => $wallet->balance,
                        'created_at' => $wallet->created_at,
                    ];
                }),
                'total_balance' => $user->wallets->sum('balance'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $usersData,
            'count' => $users->count()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
            ]);

            // Add a dummy password since authentication is not required
            $validated['password'] = bcrypt('password');

            $user = User::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
                'error' => 'User with the specified ID does not exist'
            ], 404);
        }

        $user->load('wallets');
        $totalBalance = $user->wallets->sum('balance');

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'wallets' => $user->wallets->map(function ($wallet) {
                    return [
                        'id' => $wallet->id,
                        'name' => $wallet->name,
                        'balance' => $wallet->balance,
                        'created_at' => $wallet->created_at,
                    ];
                }),
                'total_balance' => $totalBalance,
            ]
        ]);
    }
}
