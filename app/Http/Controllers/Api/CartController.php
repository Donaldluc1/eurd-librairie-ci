<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Contenu du panier
     */
    public function index(Request $request)
    {
        $sessionId = $request->header('X-Session-ID') ?? session()->getId();
        
        $cartItems = Cart::getCartItems($sessionId);
        $totalAmount = Cart::getTotalAmount($sessionId);

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $cartItems,
                'total_amount' => $totalAmount,
                'items_count' => $cartItems->sum('quantity')
            ]
        ]);
    }

    /**
     * Ajouter un article au panier
     */
    public function add(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer|min:1|max:10',
            'size' => 'nullable|string'
        ]);

        $article = Article::findOrFail($request->article_id);

        if (!$article->is_available || $article->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Article non disponible en quantité suffisante.'
            ], 400);
        }

        $sessionId = $request->header('X-Session-ID') ?? session()->getId();

        $cartItem = Cart::where('session_id', $sessionId)
            ->where('article_id', $request->article_id)
            ->where('size', $request->size)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $article->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuffisant.'
                ], 400);
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'article_id' => $request->article_id,
                'quantity' => $request->quantity,
                'size' => $request->size
            ]);
        }

        $cartCount = Cart::where('session_id', $sessionId)->sum('quantity');
        $totalAmount = Cart::getTotalAmount($sessionId);

        return response()->json([
            'success' => true,
            'message' => 'Article ajouté au panier',
            'data' => [
                'cart_count' => $cartCount,
                'total_amount' => $totalAmount
            ]
        ]);
    }

    /**
     * Mettre à jour la quantité d'un article
     */
    public function update(Request $request, Cart $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $sessionId = $request->header('X-Session-ID') ?? session()->getId();

        if ($cartItem->session_id !== $sessionId) {
            return response()->json([
                'success' => false,
                'message' => 'Article non trouvé dans votre panier.'
            ], 404);
        }

        if ($cartItem->article->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock insuffisant.'
            ], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json([
            'success' => true,
            'message' => 'Quantité mise à jour'
        ]);
    }

    /**
     * Supprimer un article du panier
     */
    public function remove(Request $request, Cart $cartItem)
    {
        $sessionId = $request->header('X-Session-ID') ?? session()->getId();

        if ($cartItem->session_id !== $sessionId) {
            return response()->json([
                'success' => false,
                'message' => 'Article non trouvé dans votre panier.'
            ], 404);
        }

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Article retiré du panier'
        ]);
    }

    /**
     * Vider le panier
     */
    public function clear(Request $request)
    {
        $sessionId = $request->header('X-Session-ID') ?? session()->getId();
        
        Cart::where('session_id', $sessionId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Panier vidé'
        ]);
    }
}

