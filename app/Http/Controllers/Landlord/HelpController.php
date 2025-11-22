<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\HelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    public function index(){
        $helpRequests = HelpRequest::with(['user', 'readBy'])->latest()->paginate(10);
        
        // Automatically mark pending help requests as read when viewing the list
        HelpRequest::where('status', 'pending')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'read_by' => Auth::id(),
                'status' => 'read'
            ]);
        
        return view('landlord.help.index', compact('helpRequests'));
    }

    public function show($id){
        $helpRequest = HelpRequest::with(['user', 'repliedBy', 'readBy'])->findOrFail($id);
        
        // Automatically mark as read if not already read
        if($helpRequest->status == 'pending' || is_null($helpRequest->read_at)){
            $helpRequest->read_at = now();
            $helpRequest->read_by = Auth::id();
            $helpRequest->status = 'read';
            $helpRequest->save();
        }
        
        return view('landlord.help.show', compact('helpRequest'));
    }

    public function reply(Request $request, $id){
        $this->validate($request, [
            'reply' => 'required|min:10'
        ]);

        $helpRequest = HelpRequest::findOrFail($id);
        $helpRequest->reply = $request->reply;
        $helpRequest->replied_by = Auth::id();
        $helpRequest->replied_at = now();
        $helpRequest->status = 'responded';
        $helpRequest->save();

        session()->flash('success', 'Reply sent successfully');
        return redirect()->back();
    }

    public function updateStatus(Request $request, $id){
        $helpRequest = HelpRequest::findOrFail($id);
        $helpRequest->status = $request->status;
        $helpRequest->save();

        session()->flash('success', 'Status updated successfully');
        return redirect()->back();
    }

    public function destroy($id){
        $helpRequest = HelpRequest::findOrFail($id);
        $helpRequest->delete();

        session()->flash('success', 'Help request deleted successfully');
        return redirect()->route('landlord.help.index');
    }
}
