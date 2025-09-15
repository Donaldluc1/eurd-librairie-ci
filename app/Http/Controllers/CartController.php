<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::getCartItems(session()->getId());
        $totalAmount = Cart::getTotalAmount(session()->getId());

        return view('cart.index', compact('cartItems', 'totalAmount'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string'
        ]);

        $article = Article::findOrFail($request->article_id);

        if (!$article->is_available || $article->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Article non disponible en quantité suffisante.'
            ]);
        }

        $sessionId = session()->getId();
        $cartItem = Cart::where('session_id', $sessionId)
            ->where('article_id', $request->article_id)
            ->where('size', $request->size)
            ->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $request->quantity
            ]);
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'article_id' => $request->article_id,
                'quantity' => $request->quantity,
                'size' => $request->size
            ]);
        }

        $cartCount = Cart::where('session_id', $sessionId)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Article ajouté au panier',
            'cart_count' => $cartCount
        ]);
    }

    public function update(Request $request, Cart $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($cartItem->session_id !== session()->getId()) {
            abort(404);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Panier mis à jour');
    }

    public function remove(Cart $cartItem)
    {
        if ($cartItem->session_id !== session()->getId()) {
            abort(404);
        }

        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Article retiré du panier');
    }

    public function clear()
    {
        Cart::where('session_id', session()->getId())->delete();

        return redirect()->route('cart.index')->with('success', 'Panier vidé');
    }
}
