@extends('layouts.backend.app')
@section('title')
    Landlord - Help Requests
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
               @include('partial.successMessage')  

                <div class="card my-5 mx-4">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Help Requests & Questions ({{ $helpRequests->total() }})</strong></h3>
                      
                    </div>
                    <!-- /.card-header -->
                    @if ($helpRequests->count() > 0)
                    <div class="">
                    <div class="table-responsive">
                      <table id="dataTableId" class="table table-bordered table-striped table-background">
                        <thead>
                        <tr>
                          <th>#</th>
                          <th>User Name</th>
                          <th>User Email</th>
                          <th>Message Preview</th>
                          <th>Status</th>
                          <th>Read Receipt</th>
                          <th>Submitted At</th>
                          <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($helpRequests as $key=>$helpRequest)
                        <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>
                            @isset($helpRequest->user->name)
                                {{ $helpRequest->user->name }}
                            @else 
                                User Deleted
                            @endisset
                          </td>
                          <td>
                            @isset($helpRequest->user->email)
                                {{ $helpRequest->user->email }}
                            @else 
                                N/A
                            @endisset
                          </td>
                          <td>{{ Str::limit($helpRequest->message, 50) }}</td>
                          <td>
                            @if($helpRequest->status == 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif($helpRequest->status == 'read')
                                <span class="badge badge-info">Read</span>
                            @else
                                <span class="badge badge-success">Responded</span>
                            @endif
                          </td>
                          <td>
                            @if($helpRequest->read_at && $helpRequest->readBy)
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success"></i> Read by <strong>{{ $helpRequest->readBy->name }}</strong><br>
                                    <small>{{ $helpRequest->read_at->format('M d, Y h:i A') }}</small>
                                </small>
                            @else
                                <span class="badge badge-secondary">Not read yet</span>
                            @endif
                          </td>
                          <td>{{ $helpRequest->created_at->format('F d, Y h:i A') }}</td>
                          <td>
                            <a href="{{ route('landlord.help.show', $helpRequest->id) }}" class="btn btn-primary btn-sm">
                                <i class="fa fa-eye"></i> View
                            </a>
                            <form action="{{ route('landlord.help.destroy', $helpRequest->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this help request?')">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </form>
                          </td>
                        </tr>
                        @endforeach    
                        </tbody>
                      </table>
                    </div>
                      
            </div> <!-- /.card-body -->
              @else 
                 <h2 class="text-center text-info font-weight-bold m-3">No Help Requests Found</h2>
              @endif

               <div class="pagination">
                   {{ $helpRequests->links() }}
                </div>
                   
            </div>
                  <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container -->
@endsection

@section('scripts')

@endsection

