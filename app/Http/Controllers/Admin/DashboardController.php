<?php

namespace App\Http\Controllers\Admin;

use App\Area;
use App\Booking;
use App\House;
use App\HelpRequest;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index(){
      $landlords = User::where('role_id', 2)->get();
      $renters = User::where('role_id', 3)->get();
      $houses = House::latest()->get();
      $areas = Area::latest()->get();
      
      // Notification counts
      $pendingBookingCount = Booking::where('booking_status', 'requested')->count();
      $pendingHelpRequestsCount = HelpRequest::where('status', 'pending')->count();
      $totalNotifications = $pendingBookingCount + $pendingHelpRequestsCount;
      
   	return view('admin.dashboard', compact('landlords', 'renters', 'houses', 'areas', 'pendingBookingCount', 'pendingHelpRequestsCount', 'totalNotifications'));
   }
}
