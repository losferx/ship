<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'role' => 'required|in:sender,traveler,both',
        ]);

        $user = Auth::user();
        $user->role = $request->role;
        $user->save();

        return response()->json(['message' => 'Role updated successfully.']);
    }
}
