<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\OrderStatus;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

final class OrderController extends Controller
{
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $path = $request->file('screenshot')->store('order-screenshots', 'public');

        Order::create([
            'product_id' => $validated['product_id'],
            'game_user_id' => $validated['game_user_id'],
            'server_id' => $validated['server_id'],
            'screenshot_path' => $path,
            'status' => OrderStatus::PENDING,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Order received. We will verify your payment and deliver soon.'),
        ]);

        return to_route('top-up');
    }
}
