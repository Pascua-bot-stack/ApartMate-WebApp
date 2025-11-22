@if(auth()->check() && is_null(auth()->user()->privacy_accepted_at))
<!-- Data Privacy Notice Popup -->
<div id="privacyPopupOverlay" class="privacy-popup-overlay">
  <div id="privacyPopup" class="privacy-popup">
    <div class="privacy-popup-header">
      <h5 class="privacy-popup-title">Data Privacy Act Notice</h5>
    </div>
    <div class="privacy-popup-body">
      <p>
        By using this service you agree to our processing of personal data for the purpose of providing and improving our services.
        <!-- Replace with full notice text or link to privacy page -->
      </p>
    </div>
    <div class="privacy-popup-footer">
      <button id="privacy-decline" type="button" class="btn btn-secondary">Decline</button>
      <button id="privacy-accept" type="button" class="btn btn-primary">I Agree</button>
    </div>
  </div>
</div>

<style>
.privacy-popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1050;
  animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.privacy-popup {
  background: white;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  max-width: 500px;
  width: 90%;
  max-height: 90vh;
  overflow: hidden;
  animation: popIn 0.3s ease-out;
}

@keyframes popIn {
  from {
    transform: scale(0.9);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}

.privacy-popup-header {
  padding: 1.25rem 1.5rem;
  border-bottom: 1px solid #e9ecef;
}

.privacy-popup-title {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #212529;
}

.privacy-popup-body {
  padding: 1.5rem;
  color: #495057;
  line-height: 1.6;
}

.privacy-popup-body p {
  margin: 0;
}

.privacy-popup-footer {
  padding: 1rem 1.5rem;
  border-top: 1px solid #e9ecef;
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
}

.privacy-popup-footer .btn {
  min-width: 100px;
}

@media (max-width: 576px) {
  .privacy-popup {
    width: 95%;
    margin: 1rem;
  }
  
  .privacy-popup-header,
  .privacy-popup-body,
  .privacy-popup-footer {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  
  .privacy-popup-footer {
    flex-direction: column-reverse;
  }
  
  .privacy-popup-footer .btn {
    width: 100%;
  }
}

.privacy-popup-overlay.hidden {
  animation: fadeOut 0.3s ease-out forwards;
}

@keyframes fadeOut {
  from {
    opacity: 1;
  }
  to {
    opacity: 0;
  }
}

.privacy-popup-overlay.hidden .privacy-popup {
  animation: popOut 0.3s ease-out forwards;
}

@keyframes popOut {
  from {
    transform: scale(1);
    opacity: 1;
  }
  to {
    transform: scale(0.9);
    opacity: 0;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var popupOverlay = document.getElementById('privacyPopupOverlay');
  if (!popupOverlay) return;

  function hidePopup() {
    popupOverlay.classList.add('hidden');
    setTimeout(function() {
      popupOverlay.style.display = 'none';
    }, 300);
  }

  // Close on overlay click
  popupOverlay.addEventListener('click', function(e) {
    if (e.target === popupOverlay) {
      // Don't close on overlay click - user must choose Accept or Decline
    }
  });

  document.getElementById('privacy-accept').addEventListener('click', function () {
    fetch("{{ route('privacy.accept') }}", {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({})
    }).then(function (r) {
      if (r.ok) {
        hidePopup();
        location.reload(); // Reload to reflect the change
      } else {
        alert('Could not save acceptance. Try again.');
      }
    }).catch(function () {
      alert('Could not save acceptance. Try again.');
    });
  });

  document.getElementById('privacy-decline').addEventListener('click', function () {
    hidePopup();
  });
});
</script>
@endif