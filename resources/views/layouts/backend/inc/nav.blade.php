@php
    use App\Booking;

    $pendingBookingCount = 0;
    if (Auth::check() && Auth::user()->role_id == 2) {
        $pendingBookingCount = Booking::where('landlord_id', Auth::id())
            ->where('booking_status', 'requested')
            ->count();
    }
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      @if(Auth::check() && Auth::user()->role_id == 2)
      <li class="nav-item">
        <a class="nav-link position-relative" href="{{ route('landlord.bookingRequestList') }}" title="Pending booking requests">
            <i class="fas fa-bell"></i>
            <span class="ml-1">Notification</span>
            @if($pendingBookingCount > 0)
                <span class="badge badge-danger navbar-badge">{{ $pendingBookingCount }}</span>
            @endif
        </a>
      </li>
      @endif

      <li class="nav-item dropdown">
        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
            {{ ucwords(Auth::user()->name) }} <span class="caret"></span>
        </a>

        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
                {{ __('Logout') }}
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </li>
    </ul>
  </nav>