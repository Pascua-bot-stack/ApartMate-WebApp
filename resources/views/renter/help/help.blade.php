@extends('layouts.backend.app')

@section('title')
    ApartMate - Help
@endsection

@section('content')
<div class="container">
  <div class="row my-4">
    <div class="col-md-12">
      <h1 class="text-center">Help & Support</h1>
    </div>
  </div>
  
  <div class="row">
    <div class="col-md-10 offset-md-1">
      @include('partial.successMessage')
      
      <!-- Your Help Requests Section -->
      @if($helpRequests->count() > 0)
      <div class="card mb-4">
        <div class="card-header">
          <h3 class="card-title">Your Help Requests ({{ $helpRequests->total() }})</h3>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Message</th>
                  <th>Status</th>
                  <th>Read Receipt</th>
                  <th>Reply</th>
                  <th>Submitted</th>
                </tr>
              </thead>
              <tbody>
                @foreach($helpRequests as $key => $request)
                <tr>
                  <td>{{ $key + 1 }}</td>
                  <td>{{ Str::limit($request->message, 50) }}</td>
                  <td>
                    @if($request->status == 'pending')
                      <span class="badge badge-warning">Pending</span>
                    @elseif($request->status == 'read')
                      <span class="badge badge-info">Read</span>
                    @else
                      <span class="badge badge-success">Responded</span>
                    @endif
                  </td>
                  <td>
                    @if($request->read_at && $request->readBy)
                      <small class="text-muted">
                        <i class="fas fa-check-circle text-success"></i> Read by <strong>{{ $request->readBy->name }}</strong><br>
                        <small>{{ $request->read_at->format('M d, Y h:i A') }}</small>
                      </small>
                    @else
                      <span class="badge badge-secondary">Not read yet</span>
                    @endif
                  </td>
                  <td>
                    @if($request->reply)
                      <span class="badge badge-success">Yes</span>
                    @else
                      <span class="badge badge-secondary">No Reply Yet</span>
                    @endif
                  </td>
                  <td>{{ $request->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          
          <!-- Detailed View -->
          <div class="mt-4">
            <h4>Request Details</h4>
            @foreach($helpRequests as $request)
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div>
                    <strong>Submitted:</strong> {{ $request->created_at->format('F d, Y h:i A') }}
                  </div>
                  <div>
                    @if($request->status == 'pending')
                      <span class="badge badge-warning">Pending</span>
                    @elseif($request->status == 'read')
                      <span class="badge badge-info">Read</span>
                    @else
                      <span class="badge badge-success">Responded</span>
                    @endif
                  </div>
                </div>
                
                @if($request->read_at && $request->readBy)
                <div class="alert alert-info mb-3">
                  <i class="fas fa-check-circle text-success"></i> 
                  <strong>Read Receipt:</strong> Your help request was read by <strong>{{ $request->readBy->name }}</strong> on {{ $request->read_at->format('F d, Y at h:i A') }}
                  <br><small class="text-muted">
                    <i class="fas fa-hourglass-half"></i> 
                    Read {{ $request->read_at->diffForHumans() }}
                  </small>
                </div>
                @else
                <div class="alert alert-warning mb-3">
                  <i class="fas fa-clock text-warning"></i> 
                  <strong>Status:</strong> Your help request hasn't been read yet by admin/landlord.
                </div>
                @endif
                
                <div class="mb-3">
                  <strong>Your Question/Message:</strong>
                  <div class="alert alert-info mt-2" style="white-space: pre-wrap;">{{ $request->message }}</div>
                </div>
                
                @if($request->reply)
                <div class="mb-2">
                  <strong>Reply from @if($request->repliedBy) {{ $request->repliedBy->name }} @else Admin/Landlord @endif:</strong>
                  <div class="alert alert-success mt-2" style="white-space: pre-wrap;">
                    {{ $request->reply }}
                    @if($request->replied_at)
                      <br><small class="text-muted">Replied on: {{ \Carbon\Carbon::parse($request->replied_at)->format('F d, Y h:i A') }}</small>
                    @endif
                  </div>
                </div>
                @else
                <div class="alert alert-secondary">
                  <i class="fa fa-clock-o"></i> Waiting for response from admin/landlord...
                </div>
                @endif
              </div>
            </div>
            @endforeach
            
            <div class="pagination">
              {{ $helpRequests->links() }}
            </div>
          </div>
        </div>
      </div>
      @endif
      
      <!-- New Request Form -->
      <div class="card">
        <div class="card-body">
          <h2 class="card-title">About ApartMate</h2>
          <p class="card-text">ApartMate is your comprehensive apartment rental management system. We help you find your perfect rental space with ease and manage your housing needs efficiently.</p>
          
          <hr>
          
          <h4>Frequently Asked Questions</h4>
          
          <div class="mb-3">
            <strong>Q: How do I search for apartments?</strong>
            <p>A: You can browse available houses from the dashboard, filter by area, or use the search function.</p>
          </div>
          
          <div class="mb-3">
            <strong>Q: How do I make a booking?</strong>
            <p>A: Navigate to the house details page and click on the booking button to submit your request.</p>
          </div>
          
          <div class="mb-3">
            <strong>Q: Can I view my booking history?</strong>
            <p>A: Yes, you can view your booking history from the sidebar menu under "History".</p>
          </div>
          
          <hr>
          
          <h4>Need More Help?</h4>
          <p>If you have any other questions or need assistance, please fill out the form below and we'll get back to you as soon as possible.</p>
          
          <form action="{{ route('renter.help.submit') }}" method="POST">
            @csrf
            <div class="form-group">
              <label for="suggestions">Send us your suggestions or questions:</label>
              <textarea class="form-control @error('suggestions') is-invalid @enderror" id="suggestions" name="suggestions" rows="4" placeholder="Enter your message here..." style="resize: vertical;" required>{{ old('suggestions') }}</textarea>
              @error('suggestions')
                  <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                  </span>
              @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection