@extends('layouts.backend.app')
@section('title')
    Admin Dashboard
@endsection
<style>
    .welcome{
        padding: 10px;
    }
    .icon{
        color: rgb(235, 227, 227) !important;
        font-size:55px !important;
        padding-bottom: 20px;
    }


    .col-md-3{
        background-color: #18355d;
        transition: 1s;
        height: 200px;
        padding: 20px;
        margin: 20px 33px; 
    }
    .number{
        color:azure;
    }
    .boxs{
        margin-top: 30px;
    }

    .col-md-3:hover{
        background: rgb(79, 99, 143)
    }
    
    .notification-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #dc3545;
        color: white;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        animation: pulse 2s infinite;
    }
    
    .dashboard-card {
        position: relative;
        cursor: pointer;
    }
    
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
        }
    }

 </style> 
@section('content')
<div class="container">
    {{-- Notification Alerts --}}
    @if($totalNotifications > 0)
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <h5 class="alert-heading"><i class="fas fa-bell mr-2"></i>You have {{ $totalNotifications }} pending notification(s)!</h5>
                <hr>
                <ul class="mb-0">
                    @if($pendingBookingCount > 0)
                        <li><strong>{{ $pendingBookingCount }}</strong> pending booking request(s) - 
                            <a href="{{ route('admin.pending.bookings') }}" class="alert-link">View Pending Bookings</a>
                        </li>
                    @endif
                    @if($pendingHelpRequestsCount > 0)
                        <li><strong>{{ $pendingHelpRequestsCount }}</strong> pending help request(s) - 
                            <a href="{{ route('admin.help.index') }}" class="alert-link">View Help Requests</a>
                        </li>
                    @endif
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>
    @endif
    
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 welcome text-center my-4">
            <h1 class="name">Welcome to Admin Panel - <span style="padding: 6px;color:white;background:grey;"> {{ Auth::user()->name }}</span></h1>  
        </div>
    </div>
    <div class="row text-center boxs">
        <div class="col-md-3 dashboard-card">
            <i class="fa fa-map-marker icon" aria-hidden="true"></i>
                <h3 class="number">Areas</h3>
                <h3 class="number"><span class="counter">{{ $areas->count() }}</span></h3>
        </div>
        <div class="col-md-3 dashboard-card">
            <i class="fa fa-home icon" aria-hidden="true"></i>
            <h3 class="number">Houses</h3>
            <h3 class="number"><span class="counter">{{ $houses->count() }}</span></h3>
        </div>
        <div class="col-md-3 dashboard-card">
            <i class="fas fa-laptop-house icon"></i>
            <h3 class="number">Landlords</h3>
            <h3 class="number"><span class="counter">{{ $landlords->count() }}</span></h3>
        </div>
        <div class="col-md-3 dashboard-card">
            <i class="fas fa-users-cog icon"></i>
            <h3 class="number">Renters</h3>
            <h3 class="number"><span class="counter">{{ $renters->count() }}</span></h3>
        </div>
    </div>
    
    {{-- Notification Badges on Cards --}}
    <div class="row text-center boxs mt-4">
        @if($pendingBookingCount > 0)
        <div class="col-md-3 dashboard-card" onclick="window.location.href='{{ route('admin.pending.bookings') }}'" style="cursor: pointer;">
            <div class="notification-badge">{{ $pendingBookingCount }}</div>
            <i class="fas fa-calendar-check icon" aria-hidden="true"></i>
            <h3 class="number">Pending Bookings</h3>
            <h3 class="number"><span class="counter">{{ $pendingBookingCount }}</span></h3>
            <small class="text-muted">Click to view</small>
        </div>
        @endif
        
        @if($pendingHelpRequestsCount > 0)
        <div class="col-md-3 dashboard-card" onclick="window.location.href='{{ route('admin.help.index') }}'" style="cursor: pointer;">
            <div class="notification-badge">{{ $pendingHelpRequestsCount }}</div>
            <i class="fas fa-question-circle icon" aria-hidden="true"></i>
            <h3 class="number">Help Requests</h3>
            <h3 class="number"><span class="counter">{{ $pendingHelpRequestsCount }}</span></h3>
            <small class="text-muted">Click to view</small>
        </div>
        @endif
    </div>
</div>
@endsection



@section('scripts')
<script src="{{ asset('backend/js/jquery.min.js') }}"></script>
<script src="{{ asset('backend/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('backend/js/jquery.counterup.min.js') }}"></script>
<script>
    $('.counter').counterUp({
        delay: 100,
        time: 3000
    });
</script>
    
@endsection
