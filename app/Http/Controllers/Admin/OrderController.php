<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Events\OrderStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\CoffeeShop;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $shops = CoffeeShop::all();
        $statuses = OrderStatus::cases();

        $orders = Order::with(['coffeeShop', 'user', 'items.modifiers'])
            ->when($request->filled('coffee_shop_id'), fn ($q) => $q->where('coffee_shop_id', $request->integer('coffee_shop_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'shops', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $oldStatus = $order->status;
        $newStatus = OrderStatus::from($validated['status']);

        if ($oldStatus !== $newStatus) {
            $order->update(['status' => $newStatus]);
            OrderStatusChanged::dispatch($order, $oldStatus, $newStatus);
        }

        return back()->with('success', "Статус заказа #{$order->id} обновлён на «{$newStatus->label()}».");
    }
}
