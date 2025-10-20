@extends('layouts.backend.app')
@section('title')
    Payment Dashboard
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @include('partial.successMessage')

            <!-- Payment Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">Total Earnings</h4>
                                    <h2 class="mb-0">${{ number_format($totalEarnings ?? 0, 2) }}</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">This Month</h4>
                                    <h2 class="mb-0">${{ number_format($monthlyEarnings ?? 0, 2) }}</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">Active Rentals</h4>
                                    <h2 class="mb-0">{{ $activeRentals ?? 0 }}</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-home fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="card-title">Pending Payments</h4>
                                    <h2 class="mb-0">${{ number_format($pendingPayments ?? 0, 2) }}</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <div class="card my-5 mx-4">
                <div class="card-header">
                    <h3 class="card-title float-left"><strong>Payment History ({{ $payments->count() ?? 0 }})</strong></h3>
                    <div class="float-right">
                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#paymentMethodModal">
                            <i class="fas fa-plus"></i> Add Payment Method
                        </button>
                    </div>
                </div>
                <!-- /.card-header -->
                @if(isset($payments) && $payments->count() > 0)
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTableId" class="table table-bordered table-striped table-background">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Renter</th>
                                    <th>Property Address</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment Method</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                <tr>
                                    <td>{{ $payment->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @isset($payment->renter->name)
                                            {{ $payment->renter->name }}
                                        @else 
                                            N/A
                                        @endisset
                                    </td>
                                    <td>{{ $payment->address }}</td>
                                    <td>${{ number_format($payment->rent, 2) }}</td>
                                    <td>
                                        @if($payment->booking_status == 'booked')
                                            <span class="badge badge-success">Paid</span>
                                        @elseif($payment->booking_status == 'requested')
                                            <span class="badge badge-warning">Pending</span>
                                        @else
                                            <span class="badge badge-secondary">Completed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-info">Cash</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm" onclick="viewPaymentDetails({{ $payment->id }})">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                                @endforeach    
                            </tbody>
                        </table>
                    </div>
                </div>
                @else 
                    <div class="card-body text-center">
                        <h2 class="text-center text-info font-weight-bold m-3">No Payment Records Found</h2>
                        <p class="text-muted">Your payment history will appear here once you have rental transactions.</p>
                    </div>
                @endif

                <div class="card-footer">
                    <div class="pagination">
                        {{ $payments->links() ?? '' }}
                    </div>
                </div>
            </div>

            <!-- Payment Methods Section -->
            <div class="card my-4 mx-4">
                <div class="card-header">
                    <h3 class="card-title float-left"><strong>Payment Methods</strong></h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-university text-primary"></i> Bank Account
                                    </h5>
                                    <p class="card-text">Primary payment method for receiving rental payments.</p>
                                    <button class="btn btn-outline-primary btn-sm">Configure</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-mobile-alt text-success"></i> Mobile Payment
                                    </h5>
                                    <p class="card-text">Receive payments through mobile payment services.</p>
                                    <button class="btn btn-outline-success btn-sm">Configure</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Method Modal -->
<div class="modal fade" id="paymentMethodModal" tabindex="-1" role="dialog" aria-labelledby="paymentMethodModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentMethodModalLabel">Add Payment Method</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label for="paymentType">Payment Type</label>
                        <select class="form-control" id="paymentType">
                            <option value="bank">GCASH QR CODE</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="accountDetails">Upload</label>
                        <input type="file" class="form-control" id="accountDetails" rows="3"></input>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Payment Method</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
    function viewPaymentDetails(id) {
        // Implement payment details view
        alert('View details for payment ID: ' + id);
</script>
@endsection