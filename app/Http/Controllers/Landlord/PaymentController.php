<?php

namespace App\Http\Controllers\Landlord;

use App\Booking;
use App\House;
use App\Http\Controllers\Controller;
use App\Payment;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with(['renter', 'house', 'booking'])
            ->where('landlord_id', Auth::id())
            ->latest()
            ->paginate(10);
        
        return view('landlord.payment.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get active bookings (booked status) for the landlord
        $bookings = Booking::with(['renter'])
            ->where('landlord_id', Auth::id())
            ->where('booking_status', 'booked')
            ->get();
        
        return view('landlord.payment.create', compact('bookings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'qr_code_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $payment = new Payment();
        $payment->landlord_id = Auth::id();
        
        // Booking is required
        $booking = Booking::findOrFail($request->booking_id);
        
        // Verify the booking belongs to the authenticated landlord
        if ($booking->landlord_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to booking.');
            return redirect()->back();
        }

        $payment->booking_id = $request->booking_id;
        $payment->renter_id = $booking->renter_id;
        
        // Find house by address from booking
        $house = House::where('address', $booking->address)->first();
        $payment->house_id = $house ? $house->id : null;
        
        $payment->amount = $request->amount;
        $payment->payment_date = $request->payment_date;
        $payment->payment_method = 'gcash';
        $payment->payment_reference = $request->payment_reference;
        $payment->notes = $request->notes;
        $payment->payment_status = 'pending';

        // Handle QR code image upload
        if ($request->hasFile('qr_code_image')) {
            $image = $request->file('qr_code_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/payment_qr_codes', $imageName);
            $payment->qr_code_image = 'payment_qr_codes/' . $imageName;
        }

        $payment->save();

        session()->flash('success', 'Payment record created successfully.');
        return redirect()->route('landlord.payment.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        // Verify the payment belongs to the authenticated landlord
        if ($payment->landlord_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to payment.');
            return redirect()->route('landlord.payment.index');
        }

        $payment->load(['renter', 'house', 'booking']);
        return view('landlord.payment.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        // Verify the payment belongs to the authenticated landlord
        if ($payment->landlord_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to payment.');
            return redirect()->route('landlord.payment.index');
        }

        $bookings = Booking::with(['renter'])
            ->where('landlord_id', Auth::id())
            ->where('booking_status', 'booked')
            ->get();

        return view('landlord.payment.edit', compact('payment', 'bookings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        // Verify the payment belongs to the authenticated landlord
        if ($payment->landlord_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to payment.');
            return redirect()->route('landlord.payment.index');
        }

        $this->validate($request, [
            'payment_status' => 'required|in:pending,completed,failed,cancelled',
            'qr_code_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $payment->payment_status = $request->payment_status;

        // Handle QR code image upload
        if ($request->hasFile('qr_code_image')) {
            // Delete old image if exists
            if ($payment->qr_code_image) {
                Storage::delete('public/' . $payment->qr_code_image);
            }
            
            $image = $request->file('qr_code_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/payment_qr_codes', $imageName);
            $payment->qr_code_image = 'payment_qr_codes/' . $imageName;
        }

        $payment->save();

        session()->flash('success', 'Payment record updated successfully.');
        return redirect()->route('landlord.payment.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        // Verify the payment belongs to the authenticated landlord
        if ($payment->landlord_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to payment.');
            return redirect()->route('landlord.payment.index');
        }

        // Delete QR code image if exists
        if ($payment->qr_code_image) {
            Storage::delete('public/' . $payment->qr_code_image);
        }

        $payment->delete();

        session()->flash('success', 'Payment record deleted successfully.');
        return redirect()->route('landlord.payment.index');
    }
}
