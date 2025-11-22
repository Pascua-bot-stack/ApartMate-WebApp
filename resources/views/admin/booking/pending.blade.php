@extends('layouts.backend.app')
@section('title')
    Admin - Pending Booking Requests
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
               @include('partial.successMessage')  

                <div class="card my-5 mx-4">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Pending Booking Requests ({{ $books->count() }})</strong></h3>
                      
                    </div>
                    <!-- /.card-header -->
                    @if ($books->count() > 0)
                    <div class="">
                    <div class="table-responsive">
                      <table id="dataTableId" class="table table-bordered table-striped table-background">
                        <thead>
                        <tr>
                          <th>Address</th>
                          <th>Date</th>
                          <th>Rent</th>
                          <th>Renter Name</th>
                          <th>Renter Contact</th>
                          <th>Renter Email</th>
                          <th>Landlord Name</th>
                          <th>Read Receipt</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($books as $book)
                        <tr>
                          <td>{{ $book->address }}</td>
                          <td>{{ $book->created_at->format('F d, Y') }}</td>
                          <td>{{ $book->rent }}</td>
                          <td>
                            @isset($book->renter->name)
                                {{ $book->renter->name }}
                            @else 
                                Renter Deleted
                            @endisset
                          </td>
                          <td>
                            @isset($book->renter->contact)
                                {{ $book->renter->contact }}
                            @else 
                                N/A
                            @endisset
                          </td>
                          <td>
                            @isset($book->renter->email)
                                {{ $book->renter->email }}
                            @else 
                                N/A
                            @endisset
                          </td>
                          <td>
                            @isset($book->landlord->name)
                                {{ $book->landlord->name }}
                            @else 
                                Landlord Deleted
                            @endisset
                          </td>
                          <td>
                            @if($book->read_at && $book->readBy)
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success"></i> Read by <strong>{{ $book->readBy->name }}</strong><br>
                                    <small>{{ $book->read_at->format('M d, Y h:i A') }}</small>
                                </small>
                            @else
                                <span class="badge badge-warning">Not read yet</span>
                            @endif
                          </td>
                        </tr>
                        @endforeach    
                        </tbody>
                      </table>
                    </div>
                      
            </div> <!-- /.card-body -->
              @else 
                 <h2 class="text-center text-info font-weight-bold m-3">No Pending Booking Requests Found</h2>
              @endif

               <div class="pagination">
                  
                </div>
                   
            </div>
                  <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container -->
@endsection

@section('scripts')

@endsection

