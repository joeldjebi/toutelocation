<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReversementOperation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReversementController extends Controller
{
    /**
     * Historique et stats des reversements (virements) pour le loueur connecté.
     */
    public function index(Request $request)
    {
        $adminId = Auth::guard('admin')->id();

        $query = ReversementOperation::whereHas('reservation.objet', function ($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        })
            ->where(function ($q) {
                $q->where('jeko_response->status', 'success')
                    ->orWhere('jeko_response->transaction->status', 'success');
            })
            ->with('reservation.objet');

        $stats = [
            'total_count' => (clone $query)->count(),
            'total_montant' => (clone $query)->sum('montant'),
            'location_count' => (clone $query)->where('type', 'location')->count(),
            'location_montant' => (clone $query)->where('type', 'location')->sum('montant'),
            'caution_count' => (clone $query)->where('type', 'caution')->count(),
            'caution_montant' => (clone $query)->where('type', 'caution')->sum('montant'),
        ];

        $reversements = $query->latest('created_at')->paginate(20);

        return view('admin.reversements.index', compact('stats', 'reversements'));
    }
}
