<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return $request->user();
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'sometimes|string|max:255|unique:users,phone,' . $user->id,
            'city' => 'sometimes|string|max:255',
            'photo_path' => 'sometimes|string|max:255', // Assuming photo is handled separately
        ]);

        $user->update($validatedData);

        return response()->json(['message' => 'Profile updated successfully.', 'user' => $user]);
    }

    public function financialHistory()
    {
        // This will be implemented in a later stage
        return response()->json(['message' => 'Financial history will be implemented later.']);
    }

    public function orderHistory()
    {
        // This will be implemented in a later stage
        return response()->json(['message' => 'Order history will be implemented later.']);
    }
}
