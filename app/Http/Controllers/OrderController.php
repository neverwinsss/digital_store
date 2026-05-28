<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пустая');
        }

        $total = $items->sum(fn ($item) => $item->subtotal);

        return view('orders.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пустая');
        }

        $order = DB::transaction(function () use ($items, $data) {
            $total = $items->sum(fn ($item) => $item->subtotal);

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
                'status' => Order::STATUS_PAID,
                'total' => $total,
                'paid_at' => now(),
                'customer_comment' => $data['customer_comment'] ?? null,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_title' => $item->product->title,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'delivery_text' => $item->product->delivery_text,
                ]);
            }

            CartItem::where('user_id', Auth::id())->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Оплата прошла успешно. Администратор скоро выдаст цифровой товар.');
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->is_admin, 403);

        $order->load('items');

        return view('orders.show', compact('order'));
    }
}
