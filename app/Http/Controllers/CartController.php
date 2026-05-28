<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $total = $items->sum(fn ($item) => $item->subtotal);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Product $product)
    {
        abort_unless($product->is_active, 404);

        $item = CartItem::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ],
            ['quantity' => 0]
        );

        $item->increment('quantity');

        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === Auth::id(), 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cartItem->update($data);

        return back()->with('success', 'Количество обновлено');
    }

    public function destroy(CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === Auth::id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Товар удалён из корзины');
    }
}
