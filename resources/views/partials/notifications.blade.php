{{-- Enhanced Notification System --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show notification-toast" role="alert" id="notification-alert">
    <i class="fas fa-check-circle mr-2"></i>
    <strong>Success!</strong> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('danger') || session('error'))
<div class="alert alert-danger alert-dismissible fade show notification-toast" role="alert" id="notification-alert">
    <i class="fas fa-exclamation-circle mr-2"></i>
    <strong>Error!</strong> {{ session('danger') ?? session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('warning'))
<div class="alert alert-warning alert-dismissible fade show notification-toast" role="alert" id="notification-alert">
    <i class="fas fa-exclamation-triangle mr-2"></i>
    <strong>Warning!</strong> {{ session('warning') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('info'))
<div class="alert alert-info alert-dismissible fade show notification-toast" role="alert" id="notification-alert">
    <i class="fas fa-info-circle mr-2"></i>
    <strong>Info!</strong> {{ session('info') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- Display validation errors --}}
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show notification-toast" role="alert" id="notification-alert">
    <i class="fas fa-exclamation-circle mr-2"></i>
    <strong>Validation Error!</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<style>
.notification-toast {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 300px;
    max-width: 500px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    animation: slideInRight 0.3s ease-out;
    border-left: 4px solid;
}

.notification-toast.alert-success {
    border-left-color: #28a745;
}

.notification-toast.alert-danger {
    border-left-color: #dc3545;
}

.notification-toast.alert-warning {
    border-left-color: #ffc107;
}

.notification-toast.alert-info {
    border-left-color: #17a2b8;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

.notification-toast.fade {
    animation: slideOutRight 0.3s ease-out forwards;
}

@media (max-width: 576px) {
    .notification-toast {
        right: 10px;
        left: 10px;
        min-width: auto;
        max-width: none;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide notifications after 5 seconds
    var notifications = document.querySelectorAll('.notification-toast');
    notifications.forEach(function(notification) {
        setTimeout(function() {
            if (notification && notification.parentNode) {
                notification.classList.add('fade');
                setTimeout(function() {
                    if (notification && notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 5000);
    });

    // Close button functionality
    var closeButtons = document.querySelectorAll('.notification-toast .close');
    closeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var notification = this.closest('.notification-toast');
            if (notification) {
                notification.classList.add('fade');
                setTimeout(function() {
                    if (notification && notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }
        });
    });
});
</script>

