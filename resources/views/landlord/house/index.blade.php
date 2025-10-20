@extends('layouts.backend.app')
@section('title')
    All Houses
@endsection
@section('content')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
               @include('partial.successMessage')  

                <div class="card my-5 mx-4">
                    <div class="card-header">
                      <h3 class="card-title float-left"><strong>Your Apartments ({{ $housecount }})</strong></h3>
                      
                    <a href="{{route('landlord.house.create')}}" class="btn btn-success btn-md float-right c-white">Add new <i class="fa fa-plus"></i></a>
                    </div>
                    <!-- /.card-header -->
                    @if ($houses->count() > 0)
                    <div class="">
                    <div class="table-responsive">
                      <table id="dataTableId" class="table table-bordered table-striped table-background">
                        <thead>
                        <tr>
                          <th>Address</th>
                          {{-- <th>Added at</th> --}}
                          <th>Contact</th>
                          <th>Number of Rooms </th>
                          <th>Status</th>
                          <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($houses as $key=>$house)
                        <tr>
                          <td>{{ $house->address }}</td>
                          {{-- <td>{{ $house->created_at->toFormattedDateString() }}</td> --}}
                          <td>{{ $house->user->contact }}</td>
                          <td>{{ $house->number_of_room }}</td>
                          <td>
                            @if ($house->status == 1)
                                Available
                            @else
                                Not Available
                            @endif
                          </td>
                          <td>
                             
                            <a href="{{ route('landlord.house.status', $house->id) }}"  class="btn btn-warning btn-sm ">Switch Status</a>
                            <a href="{{ route('landlord.house.show', $house->id) }}"  class="btn btn-success btn-sm">Details</a>
                            <a href="{{ route('landlord.house.edit', $house->id) }}"  class="btn btn-info btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm" type="button" onclick="deleteHouse({{ $house->id }})">
                                Delete
                            </button>
            
                          <form id="delete-form-{{ $house->id }}" action="{{ route('landlord.house.destroy',$house->id) }}" method="POST" style="display: none;">
                              @csrf
                              @method('DELETE')
                              
                          </form>
                          </td>
                        </tr>
                        @endforeach    
                        </tbody>
                      </table>
                    </div>
                      
            </div> <!-- /.card-body -->
              @else 
                 <h2 class="text-center text-info font-weight-bold m-3">No House Found</h2>
              @endif

               <div class="pagination">
                  {{ $houses->links() }}
                </div>
                   
            </div>
                  <!-- /.card -->
            </div>
        </div>
    </div><!-- /.container -->
 @endsection

 @section('scripts')
 <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
 <script type="text/javascript">
 function deleteHouse(id){
     // ma delete ni dayon bisag wala nay confirmation na funtion
     document.getElementById('delete-form-'+id).submit();
 }	

 </script>
@endsection