@extends('layouts.backend.app')
@section('title')
   Add Payment
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card mt-5">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Add New Payment</strong></h3>
                      <a href="{{ route('landlord.payment.index') }}" class="btn btn-secondary btn-md float-right">Back to Payments</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                    @include('partial.errors')

                    <form action="{{ route('landlord.payment.store') }}" method="POST" enctype="multipart/form-data">
					        @csrf
                        <div class="form-group">
                            <label for="booking_id">Select Booking <span class="text-danger">*</span></label>
                            <select class="form-control" id="booking_id" name="booking_id" required>
                                <option value="">Select a booking</option>
                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->id }}" data-rent="{{ $booking->rent }}">
                                        {{ $booking->renter->name }} - {{ $booking->address }} (₱{{ number_format($booking->rent, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="amount">Amount</label>
                            <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0" required>
                            <small class="form-text text-muted">Enter the payment amount</small>
                        </div>

                        <div class="form-group">
                            <label for="payment_date">Payment Date</label>
                            <input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="payment_reference">Payment Reference (Optional)</label>
                            <input type="text" class="form-control" id="payment_reference" name="payment_reference" placeholder="Transaction ID, Reference Number, etc.">
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes about the payment"></textarea>
                        </div>

                         <div class="form-group">
                             <label for="accountDetails">Upload GCash QR Code</label>
                             <input type="file" class="form-control" id="accountDetails" name="qr_code_image" accept="image/*" required>
                             <small class="form-text text-muted">Upload your GCash QR code image</small>
                         </div>

                        <div class="form-group">
                                <button type="submit" class="btn btn-success">Add Payment</button>
                                <a href="{{ route('landlord.payment.index') }}" class="btn btn-danger wave-effect" >Cancel</a>
                        </div> 
                  </form>

                  <script>
                      // Auto-fill amount when booking is selected
                      document.getElementById('booking_id').addEventListener('change', function() {
                          const selectedOption = this.options[this.selectedIndex];
                          const rent = selectedOption.getAttribute('data-rent');
                          if (rent) {
                              document.getElementById('amount').value = rent;
                          } else {
                              // Clear amount if no booking is selected
                              document.getElementById('amount').value = '';
                          }
                      });
                  </script>
                    </div>
                  </div>
            </div>
        </div>
    </div>
 @endsection