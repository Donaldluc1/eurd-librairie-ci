<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Donation;
use App\Models\DonationItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    /**
     * Créer un don
     */
    public function store(Request $request)
    {
        $rules = [
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'nullable|email|required_without:donor_phone',
            'donor_phone' => 'nullable|string|required_without:donor_email'
        ];

        $request->validate($rules);

        $sessionId = $request->header('X-Session-ID') ?? session()->getId();
        $cartItems = Cart::getCartItems($sessionId);

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Votre panier est vide'
            ], 400);
        }

        try {
            $donation = DB::transaction(function () use ($request, $cartItems, $sessionId) {
                $totalAmount = $cartItems->sum(function ($item) {
                    return $item->quantity * $item->article->donation_amount;
                });

                $donation = Donation::create([
                    'donor_name' => $request->donor_name,
                    'donor_email' => $request->donor_email,
                    'donor_phone' => $request->donor_phone,
                    'total_amount' => $totalAmount,
                    'user_id' => auth()->id(),
                    'status' => 'en_attente'
                ]);

                foreach ($cartItems as $cartItem) {
                    DonationItem::create([
                        'donation_id' => $donation->id,
                        'article_id' => $cartItem->article_id,
                        'quantity' => $cartItem->quantity,
                        'size' => $cartItem->size,
                        'unit_donation_amount' => $cartItem->article->donation_amount,
                        'total_amount' => $cartItem->quantity * $cartItem->article->donation_amount
                    ]);
                }

                // Vider le panier
                Cart::where('session_id', $sessionId)->delete();

                return $donation;
            });

            $donation->load('items.article');

            return response()->json([
                'success' => true,
                'message' => 'Don créé avec succès',
                'data' => $donation
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du don'
            ], 500);
        }
    }

    /**
     * Détails d'un don
     */
    public function show(Donation $donation)
    {
        // Vérifier que l'utilisateur peut voir ce don
        if (auth()->guest() || (auth()->user()->id !== $donation->user_id && !auth()->user()->isAdmin())) {
            return response()->json([
                'success' => false,
                'message' => 'Don non trouvé'
            ], 404);
        }

        $donation->load('items.article');

        return response()->json([
            'success' => true,
            'data' => $donation
        ]);
    }

    /**
     * Historique des dons de l'utilisateur connecté
     */
    public function userDonations()
    {
        if (auth()->guest()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentification requise'
            ], 401);
        }

        $donations = Donation::where('user_id', auth()->id())
            ->with('items.article')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $donations->items(),
            'meta' => [
                'current_page' => $donations->currentPage(),
                'last_page' => $donations->lastPage(),
                'per_page' => $donations->perPage(),
                'total' => $donations->total()
            ]
        ]);
    }
}
