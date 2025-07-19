<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'package_type' => 'required|string|max:255',
            'package_description' => 'required|string',
            'weight_kg' => 'required|numeric',
            'package_images' => 'nullable|array',
            'pickup_location' => 'required|string|max:255',
            'delivery_location' => 'required|string|max:255',
            'shipping_date' => 'required|date',
        ]);

        $order = Auth::user()->ordersAsSender()->create($validatedData);

        if ($order->traveler && $order->traveler->fcm_token) {
            $notificationController = new NotificationController();
            $notificationController->sendNotification(
                $order->traveler->fcm_token,
                'New Order Request',
                'You have received a new order request.'
            );
        }

        return response()->json(['message' => 'Order created successfully.', 'order' => $order], 201);
    }

    public function index()
    {
        $orders = Auth::user()->ordersAsSender()->latest()->get();
        return response()->json($orders);
    }
}
