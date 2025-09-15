<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = Donation::with(['items.article', 'user']);

        // Filtrer par statut
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Recherche
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'LIKE', "%{$search}%")
                  ->orWhere('donor_name', 'LIKE', "%{$search}%")
                  ->orWhere('donor_email', 'LIKE', "%{$search}%")
                  ->orWhere('donor_phone', 'LIKE', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $donations = $query->paginate(15);

        return view('admin.donations.index', compact('donations'));
    }

    public function show(Donation $donation)
    {
        $donation->load(['items.article', 'user']);
        return view('admin.donations.show', compact('donation'));
    }

    public function confirm(Donation $donation)
    {
        if ($donation->status !== 'en_attente') {
            return redirect()->back()->with('error', 'Ce don ne peut pas être confirmé');
        }

        $donation->update([
            'status' => 'confirme',
            'confirmed_at' => now()
        ]);

        return redirect()->back()->with('success', 'Don confirmé avec succès');
    }

    public function cancel(Donation $donation)
    {
        if ($donation->status === 'confirme') {
            return redirect()->back()->with('error', 'Un don confirmé ne peut pas être annulé');
        }

        $donation->update(['status' => 'annule']);

        return redirect()->back()->with('success', 'Don annulé avec succès');
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('admin.donations.index')
            ->with('success', 'Don supprimé avec succès');
    }
}
