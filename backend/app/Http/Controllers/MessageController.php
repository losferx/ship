<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Order $order)
    {
        $this->authorize('view', $order);

        $messages = $order->messages()->with('sender')->latest()->get();

        return response()->json($messages);
    }

    public function store(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $validatedData = $request->validate([
            'message' => 'required|string',
        ]);

        $user = Auth::user();
        $receiver_id = $order->sender_id === $user->id ? $order->traveler_id : $order->sender_id;

        $message = Message::create([
            'order_id' => $order->id,
            'sender_id' => $user->id,
            'receiver_id' => $receiver_id,
            'message' => $validatedData['message'],
        ]);

        // Here you would typically broadcast an event to notify the receiver
        // For now, we'll just return the message

        return response()->json(['message' => 'Message sent successfully.', 'data' => $message], 201);
    }
}
