<?php

namespace App\Http\Controllers\Renter;

use App\Booking;
use App\Area;
use App\House;
use App\Http\Controllers\Controller;
use App\Payment;
use App\Review;
use App\User;
use App\HelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $houses = House::latest()->get();
        $areas = Area::latest()->get();
        $renters = User::where('role_id', 3)->get();
        $landlords = User::where('role_id', 2)->get();
        
        // Notification counts
        $pendingBookingRequestsCount = Booking::where('renter_id', Auth::id())
            ->where('booking_status', 'requested')
            ->count();
        $pendingHelpRequestsCount = HelpRequest::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->count();
        $totalNotifications = $pendingBookingRequestsCount + $pendingHelpRequestsCount;
        
        return view('renter.dashboard', compact('renters', 'houses', 'areas', 'landlords', 'pendingBookingRequestsCount', 'pendingHelpRequestsCount', 'totalNotifications'));
    }

    public function areas(){
        $areas = Area::latest()->paginate(8);
        $areacount = Area::all()->count();
        return view('renter.area.index', compact('areas', 'areacount'));
    }



    public function allHouses(){
        $houses = House::latest()->paginate(8);
        $housecount = House::all()->count();
        return view('renter.house.index', compact('houses', 'housecount'));
    }

    public function housesDetails($id){
        $house = House::find($id);
        $stayOnceUponATime = Booking::
            where('renter_id', Auth::id())
            ->where('leave', '!=' ,"null")
            ->where('leave', '!=', "Currently Staying")
            ->where('address', $house->address)
            ->first();
            //dd($stayOnceUponATime);
        $alreadyReviewed = Review::where('house_id', $house->id)
                            ->where('user_id', Auth::id())
                            ->first();

        return view('renter.house.show', compact('house', 'stayOnceUponATime', 'alreadyReviewed')); 
    }

    public function review(Request $request){
        $this->validate($request, [
            'opinion' => 'required'
        ]);
        $review = new Review();
        $review->house_id = $request->house_id;
        $review->user_id = Auth::id();
        $review->opinion = $request->opinion;
        $review->save();
        session()->flash('success', 'Review Added Successfully');
        return redirect()->back();
    }

    public function reviewEdit($id){
        $review = Review::find($id);
        return view('renter.review.edit', compact('review'));
    }

    public function reviewUpdate(Request $request,$id){
        $this->validate($request, [
            'opinion' => 'required|min:10'
        ]);
        $review = Review::find($id);
        $review->opinion = $request->opinion;
        $review->save();
        return redirect()->route('renter.houses.details', $review->house_id)->with('success', 'Review Updated Successfully');
    }




    public function bookingHistory(){
        $books = Booking::where('renter_id', Auth::id())->where('booking_status', '!=' , "requested")->get();
        
        // Get payment QR codes for each booking
        $payments = [];
        if ($books->count() > 0) {
            $payments = Payment::where('renter_id', Auth::id())
                ->whereNotNull('qr_code_image')
                ->whereNotNull('booking_id')
                ->get()
                ->keyBy('booking_id');
        }
        
        return view('renter.booking.history', compact('books', 'payments'));
    }

    public function bookingPending(){
        $books = Booking::where('renter_id', Auth::id())
            ->where('booking_status', "requested")
            ->with(['landlord', 'readBy'])
            ->get();
        return view('renter.booking.pending', compact('books'));
    }

    public function cancelBookingRequest($id){
        Booking::find($id)->delete();

        session()->flash('success', 'Booking Request Removed Successfully');
        return redirect()->back();
    }

    public function paymentIndex(){
        $payments = Payment::where('renter_id', Auth::id())
            ->with(['booking', 'landlord', 'house'])
            ->latest()
            ->paginate(10);
        
        return view('renter.payment.index', compact('payments'));
    }

    public function paymentShow(Payment $payment){
        // Verify the payment belongs to the authenticated renter
        if ($payment->renter_id !== Auth::id()) {
            session()->flash('danger', 'Unauthorized access to payment.');
            return redirect()->route('renter.payment.index');
        }

        $payment->load(['booking', 'landlord', 'house']);
        return view('renter.payment.show', compact('payment'));
    }

    public function help(){
        $helpRequests = HelpRequest::where('user_id', Auth::id())
            ->with(['repliedBy', 'readBy'])
            ->latest()
            ->paginate(10);
        return view('renter.help.help', compact('helpRequests'));
    }

    public function submitHelpRequest(Request $request){
        $this->validate($request, [
            'suggestions' => 'required|min:10'
        ]);

        $helpRequest = new HelpRequest();
        $helpRequest->user_id = Auth::id();
        $helpRequest->message = $request->suggestions;
        $helpRequest->status = 'pending';
        $helpRequest->save();

        session()->flash('success', 'Your question/suggestion has been submitted successfully! We will get back to you soon.');
        return redirect()->back();
    }
}
