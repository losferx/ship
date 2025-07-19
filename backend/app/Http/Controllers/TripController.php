<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->documentation_status !== 'verified') {
            return response()->json(['message' => 'User not verified.'], 403);
        }

        $validatedData = $request->validate([
            'departure_country' => 'required|string|max:255',
            'arrival_country' => 'required|string|max:255',
            'arrival_date' => 'required|date',
            'available_weight_kg' => 'required|numeric',
            'ticket' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('ticket')->store('tickets', 'local');

        $trip = $user->trips()->create([
            'departure_country' => $validatedData['departure_country'],
            'arrival_country' => $validatedData['arrival_country'],
            'arrival_date' => $validatedData['arrival_date'],
            'available_weight_kg' => $validatedData['available_weight_kg'],
            'ticket_path' => $path,
        ]);

        return response()->json(['message' => 'Trip created successfully.', 'trip' => $trip], 201);
    }

    public function index()
    {
        $trips = Auth::user()->trips()->latest()->get();
        return response()->json($trips);
    }
}
