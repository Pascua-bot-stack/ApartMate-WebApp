@extends('layouts.backend.app')
@section('title')
   Edit Payment
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card mt-5">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Edit Payment</strong></h3>
                      <a href="{{ route('landlord.payment.index') }}" class="btn btn-secondary btn-md float-right">Back to Payments</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                    @include('partial.errors')

                    <form action="{{ route('landlord.payment.update', $payment->id) }}" method="POST" enctype="multipart/form-data">
					        @csrf
                            @method('PUT')
					        
                        <div class="form-group">
                            <label for="payment_status">Payment Status</label>
                            <select class="form-control" id="payment_status" name="payment_status" required>
                                <option value="pending" {{ $payment->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $payment->payment_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ $payment->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="cancelled" {{ $payment->payment_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="qr_code_image">Upload GCash QR Code</label>
                            <input type="file" class="form-control" id="qr_code_image" name="qr_code_image" accept="image/*">
                            <small class="form-text text-muted">Upload QR code image for GCash payments</small>
                            
                            @if($payment->qr_code_image)
                            <div class="mt-2">
                                <label>Current QR Code:</label>
                                <img src="{{ asset('storage/' . $payment->qr_code_image) }}" alt="Current QR Code" class="img-fluid" style="max-width: 200px;">
                            </div>
                            @endif
                        </div>

                        <div class="form-group">
                                <button type="submit" class="btn btn-success">Update Payment</button>
                                <a href="{{ route('landlord.payment.show', $payment->id) }}" class="btn btn-info">View Payment</a>
                                <a href="{{ route('landlord.payment.index') }}" class="btn btn-danger wave-effect" >Cancel</a>
                        </div> 
                  </form>
                    </div>
                  </div>
            </div>
        </div>
    </div>
 @endsection
