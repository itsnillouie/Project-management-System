@extends('layouts/blankLayout')

@section('title', '2FA Verification')

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">

      <div class="card px-sm-6 px-0">
        <div class="card-body text-center">

          <h4 class="mb-2">Scan QR Code</h4>
          <p class="mb-4">Use Google Authenticator</p>

          <div class="mb-4">
            {!! $QR_Image !!}
          </div>

          <button class="btn btn-primary w-100 mb-3" onclick="showOTP()">
            Continue
          </button>

          <div id="otpForm" style="display:none;">
            <form id="frmOTP">
              @csrf

              <input type="text" name="login_otp" class="form-control mb-3"
                     placeholder="Enter 6-digit code" required>

              <button class="btn btn-success w-100">
                Verify
              </button>
            </form>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<script>
function showOTP() {
  document.getElementById('otpForm').style.display = 'block';
}

document.getElementById('frmOTP').addEventListener('submit', function(e) {
  e.preventDefault();

  fetch("{{ route('postLogin2FA') }}", {
    method: "POST",
    headers: {
      "X-CSRF-TOKEN": "{{ csrf_token() }}",
      "Accept": "application/json"
    },
    body: new FormData(this)
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    if (data.redirect_url) {
      window.location.href = data.redirect_url;
    }
  });
});
</script>
@endsection