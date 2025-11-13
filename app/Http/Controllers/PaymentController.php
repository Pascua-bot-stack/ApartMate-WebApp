<?php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Payment;

class PaymentController extends Controller
{
    public function uploadReceipt(Request $request, $paymentId)
    {
        $request->validate([
            'receipt' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $payment = Payment::findOrFail($paymentId);

        if ($payment->renter_id !== Auth::id()) {
            abort(403);
        }

        $path = $request->file('receipt')->store('receipts', 'public');

        $payment->receipt_path = $path;
        $payment->save();

        return back()->with('status', 'Receipt uploaded successfully.');
    }
}