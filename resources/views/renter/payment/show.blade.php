@extends('layouts.backend.app')
@section('title')
    Payment Details
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                @include('partial.successMessage')
                
                <div class="card mt-5">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Payment Details</strong></h3>
                      <a href="javascript:history.back()" class="btn btn-secondary btn-md float-right">Back</a>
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
                                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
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
                                <img src="{{ $payment->qr_code_url }}" alt="QR Code" class="img-fluid" style="max-width: 300px; cursor: pointer;" onclick="openImageModal('{{ $payment->qr_code_url }}')">
                                <br><small class="text-muted">Click image to zoom</small>
                            </div>
                        </div>
                        @endif

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Payment Receipt</h5>
                                @if($payment->receipt_url)
                                    <div class="mb-3">
                                        <img src="{{ $payment->receipt_url }}" alt="Payment Receipt" class="img-fluid" style="max-width: 400px; cursor: pointer; border: 1px solid #ddd; padding: 5px;" onclick="openImageModal('{{ $payment->receipt_url }}')">
                                        <br><small class="text-muted">Click image to zoom</small>
                                    </div>
                                    <form action="{{ route('renter.payment.uploadReceipt', $payment->id) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                                        @csrf
                                        <div class="form-group">
                                            <label for="receipt">Update Receipt</label>
                                            <input type="file" class="form-control-file" id="receipt" name="receipt" accept="image/*" required>
                                            <small class="form-text text-muted">Upload a new receipt to replace the existing one (Max: 5MB)</small>
                                        </div>
                                        <button type="submit" class="btn btn-warning btn-sm">Update Receipt</button>
                                    </form>
                                @else
                                    <div class="alert alert-info">
                                        <p>No receipt uploaded yet. Please upload your payment receipt after making the payment.</p>
                                    </div>
                                    <form action="{{ route('renter.payment.uploadReceipt', $payment->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="receipt">Upload Receipt</label>
                                            <input type="file" class="form-control-file" id="receipt" name="receipt" accept="image/*" required>
                                            <small class="form-text text-muted">Upload your payment receipt (Max: 5MB, Formats: JPEG, PNG, JPG, GIF)</small>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Upload Receipt</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <p class="text-muted"><small>Contact your landlord for any payment inquiries.</small></p>
                            </div>
                        </div>
                    </div>
                   
                    <!-- /.card-body -->
                  </div>
                  <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container -->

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
        function openImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            $('#imageModal').modal('show');
        }
    </script>
 @endsection

