@extends('layouts.backend.app')
@section('title')
    Payment Details
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card mt-5">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Payment Details</strong></h3>
                      <a href="{{ route('landlord.payment.index') }}" class="btn btn-secondary btn-md float-right">Back to Payments</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Payment ID</th>
                                        <td>{{ $payment->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Renter</th>
                                        <td>{{ $payment->renter ? $payment->renter->name : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Property Address</th>
                                        <td>{{ $payment->booking ? $payment->booking->address : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Amount</th>
                                        <td><strong>₱{{ number_format($payment->amount, 2) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Payment Date</th>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Payment Method</th>
                                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Payment Status</th>
                                        <td>
                                            <span class="badge badge-{{ $payment->payment_status == 'completed' ? 'success' : ($payment->payment_status == 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($payment->payment_status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Payment Reference</th>
                                        <td>{{ $payment->payment_reference ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th>
                                        <td>{{ $payment->created_at->format('M d, Y H:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Updated At</th>
                                        <td>{{ $payment->updated_at->format('M d, Y H:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        @if($payment->notes)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h5>Notes</h5>
                                <div class="alert alert-info">
                                    {{ $payment->notes }}
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($payment->qr_code_url)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <h5>QR Code Image</h5>
                                <img src="{{ $payment->qr_code_url }}" alt="QR Code" class="img-fluid" style="max-width: 300px; cursor: pointer;" onclick="openImageModal('{{ $payment->qr_code_url }}', 'GCash QR Code')">
                                <br><small class="text-muted">Click image to zoom</small>
                            </div>
                        </div>
                        @endif

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Payment Receipt</h5>
                                @if($payment->receipt_url)
                                    <div class="mb-3">
                                        <img src="{{ $payment->receipt_url }}" alt="Payment Receipt" class="img-fluid" style="max-width: 400px; cursor: pointer; border: 1px solid #ddd; padding: 5px;" onclick="openImageModal('{{ $payment->receipt_url }}', 'Payment Receipt')">
                                        <br><small class="text-muted">Click image to zoom</small>
                                        <br><small class="text-success"><i class="fa fa-check-circle"></i> Receipt uploaded by {{ $payment->renter ? $payment->renter->name : 'N/A' }}</small>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <p><i class="fa fa-exclamation-triangle"></i> No receipt uploaded by renter yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <a href="{{ route('landlord.payment.edit', $payment->id) }}" class="btn btn-primary">Edit Payment</a>
                                <button class="btn btn-danger" type="button" onclick="deletePayment({{ $payment->id }})">
                                    Delete Payment
                                </button>
                            </div>
                        </div>
                    </div>
                   
                    <!-- /.card-body -->
                  </div>
                  <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container -->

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

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Image Preview" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script>
        function openImageModal(imageSrc, title) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModalLabel').textContent = title || 'Image Preview';
            $('#imageModal').modal('show');
        }
    </script>
 @endsection



