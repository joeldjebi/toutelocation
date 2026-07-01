<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PaymentOperator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentOperatorController extends Controller
{
    public function index()
    {
        $operators = PaymentOperator::query()
            ->orderByRaw('actif DESC')
            ->orderBy('code')
            ->get();

        return view('super-admin.payment-operateurs.index', compact('operators'));
    }

    public function update(Request $request, PaymentOperator $paymentOperator)
    {
        $validator = Validator::make($request->all(), [
            'libelle' => 'required|string|max:255',
            'actif' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $paymentOperator->update([
            'libelle' => $request->libelle,
            'actif' => (bool) $request->actif,
        ]);

        return redirect()->route('super-admin.payment-operateurs.index')
            ->with('success', 'Moyen de paiement mis a jour avec succès.');
    }
}

