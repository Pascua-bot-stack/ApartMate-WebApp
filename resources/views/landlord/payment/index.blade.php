@extends('layouts.backend.app')
@section('title')
    Payment Management
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
             
               @include('partial.successMessage')

               <div class="card mt-5">
                    <div class="card-header">
                        <h3>Payment Management</h3>
                        <a href="{{ route('landlord.payment.create') }}" class="btn btn-success btn-md float-right c-white">Add New Payment <i class="fa fa-plus"></i></a>
                    </div>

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
                            <th>Receipt</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($payments as $payment)
                        <tr>
                          <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                          <td>{{ $payment->renter ? $payment->renter->name : 'N/A' }}</td>
                          <td>{{ $payment->booking ? $payment->booking->address : 'N/A' }}</td>
                          <td>₱{{ number_format($payment->amount, 2) }}</td>
                          <td>
                            <span class="badge badge-{{ $payment->payment_status == 'completed' ? 'success' : ($payment->payment_status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($payment->payment_status) }}
                            </span>
                          </td>
                          <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                          <td>
                            @if($payment->receipt_url)
                                <span class="badge badge-success">Uploaded</span>
                                <br><small class="text-muted">View in details</small>
                            @else
                                <span class="badge badge-warning">Not Uploaded</span>
                            @endif
                          </td>
                          <td>
                            <a href="{{ route('landlord.payment.show', $payment->id) }}" class="btn btn-success btn-sm">View</a>
                            <a href="{{ route('landlord.payment.edit', $payment->id) }}" class="btn btn-info btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm" type="button" onclick="deletePayment({{ $payment->id }})">
                                Delete
                            </button>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="8" class="text-center">No payments found.</td>
                        </tr>
                        @endforelse
                        </tbody>
                      </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $payments->links() }}
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Form -->
    <form id="delete-form" action="" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function deletePayment(paymentId) {
            if (confirm('Are you sure you want to delete this payment record?')) {
                document.getElementById('delete-form').action = '{{ route("landlord.payment.destroy", ":id") }}'.replace(':id', paymentId);
                document.getElementById('delete-form').submit();
            }
        }
    </script>
@endsection
