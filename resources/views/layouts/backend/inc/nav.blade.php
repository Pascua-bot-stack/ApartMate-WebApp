@php
    use App\Booking;
    use App\HelpRequest;

    $pendingBookingCount = 0;
    $pendingHelpRequestsCount = 0;
    $pendingBookingRequestsCount = 0;
    $notificationCount = 0;

    if (Auth::check()) {
        // For Landlord
        if (Auth::user()->role_id == 2) {
            $pendingBookingCount = Booking::where('landlord_id', Auth::id())
                ->where('booking_status', 'requested')
                ->count();
            $pendingHelpRequestsCount = HelpRequest::where('status', 'pending')
                ->count();
            $notificationCount = $pendingBookingCount + $pendingHelpRequestsCount;
        }
        // For Renter
        elseif (Auth::user()->role_id == 3) {
            $pendingBookingRequestsCount = Booking::where('renter_id', Auth::id())
                ->where('booking_status', 'requested')
                ->count();
            $pendingHelpRequestsCount = HelpRequest::where('user_id', Auth::id())
                ->where('status', 'pending')
                ->count();
            $notificationCount = $pendingBookingRequestsCount + $pendingHelpRequestsCount;
        }
        // For Admin
        elseif (Auth::user()->role_id == 1) {
            $pendingBookingCount = Booking::where('booking_status', 'requested')->count();
            $pendingHelpRequestsCount = HelpRequest::where('status', 'pending')->count();
            $notificationCount = $pendingBookingCount + $pendingHelpRequestsCount;
        }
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
      @if(Auth::check())
      <li class="nav-item dropdown">
        <a class="nav-link position-relative" href="#" data-toggle="dropdown" title="Notifications">
            <i class="fas fa-bell"></i>
            <span class="ml-1 d-none d-md-inline">Notifications</span>
            @if($notificationCount > 0)
                <span class="badge badge-danger navbar-badge">{{ $notificationCount }}</span>
            @endif
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">
                @if($notificationCount > 0)
                    {{ $notificationCount }} New Notification(s)
                @else
                    No New Notifications
                @endif
            </span>
            <div class="dropdown-divider"></div>
            
            @if(Auth::user()->role_id == 2)
                {{-- Landlord Notifications --}}
                @if($pendingBookingCount > 0)
                    <a href="{{ route('landlord.bookingRequestList') }}" class="dropdown-item">
                        <i class="fas fa-calendar-check mr-2"></i>
                        {{ $pendingBookingCount }} Pending Booking{{ $pendingBookingCount > 1 ? 's' : '' }}
                        <span class="float-right text-muted text-sm">{{ $pendingBookingCount }} new</span>
                    </a>
                    @if($pendingHelpRequestsCount > 0)
                    <div class="dropdown-divider"></div>
                    @endif
                @endif
                @if($pendingHelpRequestsCount > 0)
                    <a href="{{ route('landlord.help.index') }}" class="dropdown-item">
                        <i class="fas fa-question-circle mr-2"></i>
                        {{ $pendingHelpRequestsCount }} Help Request{{ $pendingHelpRequestsCount > 1 ? 's' : '' }}
                        <span class="float-right text-muted text-sm">{{ $pendingHelpRequestsCount }} pending</span>
                    </a>
                @endif
            @elseif(Auth::user()->role_id == 3)
                {{-- Renter Notifications --}}
                @if($pendingBookingRequestsCount > 0)
                    <a href="{{ route('renter.booking.pending') }}" class="dropdown-item">
                        <i class="fas fa-clock mr-2"></i>
                        {{ $pendingBookingRequestsCount }} Pending Booking{{ $pendingBookingRequestsCount > 1 ? 's' : '' }}
                        <span class="float-right text-muted text-sm">{{ $pendingBookingRequestsCount }} waiting</span>
                    </a>
                    <div class="dropdown-divider"></div>
                @endif
                @if($pendingHelpRequestsCount > 0)
                    <a href="{{ route('renter.help') }}" class="dropdown-item">
                        <i class="fas fa-question-circle mr-2"></i>
                        {{ $pendingHelpRequestsCount }} Help Request{{ $pendingHelpRequestsCount > 1 ? 's' : '' }}
                        <span class="float-right text-muted text-sm">{{ $pendingHelpRequestsCount }} pending</span>
                    </a>
                @endif
            @elseif(Auth::user()->role_id == 1)
                {{-- Admin Notifications --}}
                @if($pendingBookingCount > 0)
                    <a href="{{ route('admin.booked.list') }}" class="dropdown-item">
                        <i class="fas fa-calendar-check mr-2"></i>
                        {{ $pendingBookingCount }} Pending Booking{{ $pendingBookingCount > 1 ? 's' : '' }}
                        <span class="float-right text-muted text-sm">{{ $pendingBookingCount }} new</span>
                    </a>
                    <div class="dropdown-divider"></div>
                @endif
                @if($pendingHelpRequestsCount > 0)
                    <a href="{{ route('admin.help.index') }}" class="dropdown-item">
                        <i class="fas fa-question-circle mr-2"></i>
                        {{ $pendingHelpRequestsCount }} Help Request{{ $pendingHelpRequestsCount > 1 ? 's' : '' }}
                        <span class="float-right text-muted text-sm">{{ $pendingHelpRequestsCount }} pending</span>
                    </a>
                @endif
            @endif
            
            @if($notificationCount == 0)
                <span class="dropdown-item text-center text-muted">
                    <small>All caught up!</small>
                </span>
            @endif
        </div>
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