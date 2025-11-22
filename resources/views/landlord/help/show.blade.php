@extends('layouts.backend.app')
@section('title')
   Landlord - Help Request Details
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card mt-5">
                    <div class="card-header">
                      <div class="d-flex justify-content-between">
                          <div>
                              <h3><strong>Help Request Details</strong></h3>
                          </div>
                          <div>
                              <a class="btn btn-danger" href="{{ route('landlord.help.index') }}"> Back</a>
                          </div>
                      </div>
                  
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        @include('partial.successMessage')
                        
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th>User Name</th>
                                    <td>
                                        @isset($helpRequest->user->name)
                                            {{ $helpRequest->user->name }}
                                        @else 
                                            User Deleted
                                        @endisset
                                    </td>
                                </tr>
                                <tr>
                                    <th>User Email</th>
                                    <td>
                                        @isset($helpRequest->user->email)
                                            {{ $helpRequest->user->email }}
                                        @else 
                                            N/A
                                        @endisset
                                    </td>
                                </tr>
                                <tr>
                                    <th>User Contact</th>
                                    <td>
                                        @isset($helpRequest->user->contact)
                                            {{ $helpRequest->user->contact }}
                                        @else 
                                            N/A
                                        @endisset
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($helpRequest->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($helpRequest->status == 'read')
                                            <span class="badge badge-info">Read</span>
                                        @else
                                            <span class="badge badge-success">Responded</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($helpRequest->read_at && $helpRequest->readBy)
                                <tr>
                                    <th>📖 Read Receipt</th>
                                    <td>
                                        <div class="alert alert-info mb-0">
                                            <i class="fas fa-check-circle text-success"></i> 
                                            <strong>Read by:</strong> {{ $helpRequest->readBy->name }}<br>
                                            <i class="far fa-clock text-muted"></i> 
                                            <strong>Read on:</strong> {{ $helpRequest->read_at->format('F d, Y at h:i A') }}<br>
                                            <small class="text-muted">
                                                <i class="fas fa-hourglass-half"></i> 
                                                Read {{ $helpRequest->read_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Submitted At</th>
                                    <td>{{ $helpRequest->created_at->format('F d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Message / Question</th>
                                    <td>
                                        <div class="alert alert-info" style="white-space: pre-wrap;">{{ $helpRequest->message }}</div>
                                    </td>
                                </tr>
                                @if($helpRequest->reply)
                                <tr>
                                    <th>Reply</th>
                                    <td>
                                        <div class="alert alert-success" style="white-space: pre-wrap;">
                                            <strong>Reply from @if($helpRequest->repliedBy) {{ $helpRequest->repliedBy->name }} @else Landlord @endif:</strong><br>
                                            {{ $helpRequest->reply }}
                                            @if($helpRequest->replied_at)
                                                <br><small class="text-muted">Replied on: {{ \Carbon\Carbon::parse($helpRequest->replied_at)->format('F d, Y h:i A') }}</small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </table>
                          </div>

                          <div class="mt-4">
                              @if(!$helpRequest->reply)
                              <h5>Send Reply</h5>
                              <form action="{{ route('landlord.help.reply', $helpRequest->id) }}" method="POST">
                                  @csrf
                                  <div class="form-group">
                                      <textarea name="reply" class="form-control @error('reply') is-invalid @enderror" rows="5" placeholder="Enter your reply here..." required>{{ old('reply') }}</textarea>
                                      @error('reply')
                                          <span class="invalid-feedback" role="alert">
                                              <strong>{{ $message }}</strong>
                                          </span>
                                      @enderror
                                  </div>
                                  <button type="submit" class="btn btn-success">Send Reply</button>
                              </form>
                              <hr>
                              @endif
                              <h5>Update Status</h5>
                              <form action="{{ route('landlord.help.updateStatus', $helpRequest->id) }}" method="POST">
                                  @csrf
                                  <div class="form-group">
                                      <select name="status" class="form-control" style="width: 200px; display: inline-block;">
                                          <option value="pending" {{ $helpRequest->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                          <option value="read" {{ $helpRequest->status == 'read' ? 'selected' : '' }}>Read</option>
                                          <option value="responded" {{ $helpRequest->status == 'responded' ? 'selected' : '' }}>Responded</option>
                                      </select>
                                      <button type="submit" class="btn btn-primary ml-2">Update Status</button>
                                  </div>
                              </form>
                          </div>
                    </div>
                   
                    <!-- /.card-body -->
                  </div>
                  <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container -->
@endsection

@section('scripts')

@endsection

