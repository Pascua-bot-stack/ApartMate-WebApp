<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Payment;

class PaymentController extends Controller
{
    public function uploadReceipt(Request $request, Payment $payment)
    {
        // Verify the payment belongs to the authenticated renter
        if ($payment->renter_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to payment.');
            return redirect()->route('renter.payment.index');
        }

        $request->validate([
            'receipt' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Delete old receipt if exists
        if ($payment->receipt_path && Storage::disk('public')->exists($payment->receipt_path)) {
            Storage::disk('public')->delete($payment->receipt_path);
        }

        // Store new receipt
        $image = $request->file('receipt');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('public/payment_receipts', $imageName);

        $payment->receipt_path = 'payment_receipts/' . $imageName;
        $payment->save();

        session()->flash('success', 'Receipt uploaded successfully.');
        return redirect()->back();
    }
}