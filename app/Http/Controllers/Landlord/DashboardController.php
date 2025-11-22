<?php

namespace App\Http\Controllers\Landlord;

use App\Area;
use App\Booking;
use App\HelpRequest;
use App\House;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
   public function index(){
        $renters = User::where('role_id', 3)->get();
        $houses = House::where('user_id', Auth::id())->latest()->get();
        $areas = Area::latest()->get();
        
        // Notification counts
        $pendingBookingCount = Booking::where('landlord_id', Auth::id())
            ->where('booking_status', 'requested')
            ->count();
        $pendingHelpRequestsCount = HelpRequest::where('status', 'pending')
            ->count();
        $totalNotifications = $pendingBookingCount + $pendingHelpRequestsCount;
        
        return view('landlord.dashboard', compact('renters', 'houses', 'areas', 'pendingBookingCount', 'pendingHelpRequestsCount', 'totalNotifications'));
    }
}
