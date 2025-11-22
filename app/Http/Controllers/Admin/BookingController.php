<?php

namespace App\Http\Controllers\Admin;

use App\Booking;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function bookedList(){
        $books = Booking::with(['renter', 'landlord', 'readBy'])
            ->where('booking_status', '=', 'booked')
            ->get();
        
        return view('admin.booking.booked', compact('books'));
    }

    public function pendingList(){
        $books = Booking::with(['renter', 'landlord', 'readBy'])
            ->where('booking_status', 'requested')
            ->get();
        
        // Automatically mark booking requests as read when viewing
        Booking::where('booking_status', 'requested')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'read_by' => Auth::id()
            ]);
        
        return view('admin.booking.pending', compact('books'));
    }


    public function historyList(){
        $books = Booking::where('booking_status', '!=', 'requested')->where('booking_status', '!=', 'booked')->get();
        return view('admin.booking.history', compact('books'));
    }

    public function removeBooking($id){
        $booking = Booking::findOrFail($id);
        $booking->delete();
        
        return redirect()->back()->with('success', 'Booking removed successfully!');
    }
}
