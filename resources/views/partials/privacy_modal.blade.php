<?php
@if(auth()->check() && is_null(auth()->user()->privacy_accepted_at))
<!-- Data Privacy Notice Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Data Privacy Act Notice</h5>
      </div>
      <div class="modal-body">
        <p>
          By using this service you agree to our processing of personal data for the purpose of providing and improving our services.
          <!-- Replace with full notice text or link to privacy page -->
        </p>
      </div>
      <div class="modal-footer">
        <button id="privacy-decline" type="button" class="btn btn-secondary" data-bs-dismiss="modal">Decline</button>
        <button id="privacy-accept" type="button" class="btn btn-primary">I Agree</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('privacyModal');
  if (!modalEl) return;
  // Requires Bootstrap JS to be loaded in the layout
  var privacyModal = new bootstrap.Modal(modalEl);
  privacyModal.show();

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
      if (r.ok) privacyModal.hide();
      else alert('Could not save acceptance. Try again.');
    }).catch(function () {
      alert('Could not save acceptance. Try again.');
    });
  });

  document.getElementById('privacy-decline').addEventListener('click', function () {
    privacyModal.hide();
  });
});
</script>
@endif