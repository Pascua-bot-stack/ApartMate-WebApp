@extends('layouts.backend.app')
@section('title')
    Payment History
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
             
               @include('partial.successMessage')

               <div class="card mt-5">
                    <div class="card-header">
                        <h3>My Payment History</h3>
                    </div>

                    <div class="card-body">
                    <div class="table-responsive">
                      <table id="dataTableId" class="table table-bordered table-striped table-background">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Property Address</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Payment Method</th>
                            <th>GCash QR Code</th>
                            <th>Receipt</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($payments as $payment)
                        <tr>
                          <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                          <td>{{ $payment->booking ? $payment->booking->address : 'N/A' }}</td>
                          <td>₱{{ number_format($payment->amount, 2) }}</td>
                          <td>
                            <span class="badge badge-{{ $payment->payment_status == 'completed' ? 'success' : ($payment->payment_status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($payment->payment_status) }}
                            </span>
                          </td>
                          <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                          <td>
                            @if($payment->qr_code_url)
                                <img src="{{ $payment->qr_code_url }}" alt="GCash QR Code" class="img-fluid qr-code-thumbnail" style="max-width: 100px; height: auto; cursor: pointer;" onclick="openImageModal('{{ $payment->qr_code_url }}')">
                                <br><small class="text-muted">Click to zoom</small>
                            @else
                                <span class="text-muted">No QR code available</span>
                            @endif
                          </td>
                          <td>
                            @if($payment->receipt_url)
                                <span class="badge badge-success">Uploaded</span>
                                <br><small class="text-muted">View in details</small>
                            @else
                                <span class="badge badge-warning">Not Uploaded</span>
                            @endif
                          </td>
                          <td>
                            <a href="{{ route('renter.payment.show', $payment->id) }}" class="btn btn-info btn-sm">View Details</a>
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

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">GCash QR Code</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="GCash QR Code" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script>
        function openImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            $('#imageModal').modal('show');
        }
    </script>
@endsection

