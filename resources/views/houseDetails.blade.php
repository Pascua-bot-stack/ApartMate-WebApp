@extends('layouts.frontend.app')

@section('title','Home')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card my-5">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3><strong>Apartment Details</strong></h3>

                        </div>
                        <div>
                            <a class="btn btn-danger" href="{{ route('welcome') }}"> Back</a>

                            @guest
                            <a href="" onclick="guestBooking()" class="btn btn-info">Apply for booking</a>
                            @else

                            @if (Auth::user()->role_id == 3)
                            <button class="btn btn-info" type="button" onclick="renterBooking({{ $house->id }})">
                                Apply for booking
                            </button>

                            <form id="booking-form-{{ $house->id }}" action="{{ route('booking', $house->id) }}"
                                method="POST" style="display: none;">
                                @csrf
                            </form>
                            @endif
                            @endguest
                        </div>
                    </div>

                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <tr>
                                @include('partial.successMessage')
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $house->address }}</td>
                            </tr>
                            <tr>
                                <th>Area</th>
                                <td>{{ $house->area->name }}</td>
                            </tr>
                            <tr>
                                <th>Owner Name</th>
                                <td>{{ $house->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Owners Contact</th>
                                <td>{{ $house->contact }}</td>
                            </tr>
                            <tr>
                                <th>Number of Rooms</th>
                                <td>{{ $house->number_of_room }}</td>
                            </tr>

                            <tr>
                                <th>Number of Toilet</th>
                                <td>{{ $house->number_of_toilet }}</td>
                            </tr>

                            <!-- <tr>
                                <th>Number of belcony</th>
                                <td>{{ $house->number_of_belcony }}</td>
                            </tr> -->

                            <tr>
                                <th>Rent</th>
                                <td>₱{{ $house->rent }}</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($house->status == 1)
                                    <span class="btn btn-success">Available</span>
                                    @else
                                    <span class="btn btn-danger">Not Available</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Images</th>
                                <td>
                                    <div class="addthis_inline_share_toolbox"></div>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="row gallery">
                        @foreach (json_decode($house->images) as $picture)
                        <div class="col-md-3">
                            <a href="{{ asset('images/'.$picture) }}">
                                <img src="{{ asset('images/'.$picture) }}" class="img-fluid m-2"
                                    style="height: 150px;width: 100%; ">
                            </a>
                        </div>
                        @endforeach
                    </div>


                </div>



                <!-- /.card-body -->
            </div>
            <!-- /.card -->





        </div>
    </div>



    @if ($house->reviews->count() > 0)
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card my-5">
                <div class="card-header bg-dark text-white">
                    <strong>Renter Reviews of this house ({{ $house->reviews->count() }})</strong>
                </div>

                <div class="card-body">
                    @foreach ($house->reviews as $review)
                    <div class="card mb-3">
                        <div class="card-header">
                            <img class="mr-3"
                                src="{{ $review->user->image!=null ? asset('storage/profile_photo/'. $review->user->image) : asset('storage/profile_photo/default.png') }}"
                                width="35" height="35"
                                style="border-radius: 50%"><strong>{{ $review->user->name }}</strong>
                        </div>
                        <div class="card-body">
                            <p class="text-justify">
                                {{ $review->opinion }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif



</div><!-- /.container -->

@endsection




@section('scripts')
<script src="{{ asset('vendor/baguettebox/baguetteBox.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
    window.addEventListener('load', function() {
        baguetteBox.run('.gallery', {
            animation: 'fadeIn',
            noScrollbars: true
        });
   });

   function guestBooking(){
            alert('You must be logged in to do that');
            event.preventDefault();
            document.location.href = "{{ route('register') }}";

    }

    function renterBooking(id){
        confirm('Are you sure, you want to apply for booking this house?');
        event.preventDefault();
        document.getElementById('booking-form-'+id).submit();
       }

</script>
<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-5f5fb96836345445"></script>
@endsection



@section('css')
<link rel="stylesheet" href="{{ asset('vendor/baguettebox/baguetteBox.min.css') }}">
@endsection