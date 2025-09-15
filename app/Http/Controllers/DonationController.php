<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Donation;
use App\Models\DonationItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function checkout()
    {
        $cartItems = Cart::getCartItems(session()->getId());
        $totalAmount = Cart::getTotalAmount(session()->getId());

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
        }

        return view('donation.checkout', compact('cartItems', 'totalAmount'));
    }

    public function store(Request $request)
    {
        $rules = [
            'donor_name' => 'required|string|max:255'
        ];

        if (auth()->guest()) {
            $rules['donor_email'] = 'nullable|email|required_without:donor_phone';
            $rules['donor_phone'] = 'nullable|string|required_without:donor_email';
        }

        $request->validate($rules);

        $cartItems = Cart::getCartItems(session()->getId());
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide');
        }

        DB::transaction(function () use ($request, $cartItems) {
            $totalAmount = $cartItems->sum(function ($item) {
                return $item->quantity * $item->article->donation_amount;
            });

            $donation = Donation::create([
                'donor_name' => $request->donor_name,
                'donor_email' => auth()->check() ? auth()->user()->email : $request->donor_email,
                'donor_phone' => auth()->check() ? auth()->user()->phone : $request->donor_phone,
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
            Cart::where('session_id', session()->getId())->delete();

            session()->flash('donation_reference', $donation->reference);
        });

        return redirect()->route('donation.confirmation');
    }

    public function confirmation()
    {
        $reference = session('donation_reference');
        
        if (!$reference) {
            return redirect()->route('home');
        }

        $donation = Donation::where('reference', $reference)->with('items.article')->first();

        return view('donation.confirmation', compact('donation'));
    }
}
