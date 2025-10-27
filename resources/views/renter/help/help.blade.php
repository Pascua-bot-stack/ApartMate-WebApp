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
    <div class="col-md-8 offset-md-2">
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
          
          <form action="#">
            <div class="form-group">
              <label for="suggestions">Send us your suggestions or questions:</label>
              <textarea class="form-control" id="suggestions" name="suggestions" rows="4" placeholder="Enter your message here..." style="resize: vertical;"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection