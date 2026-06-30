@extends('layouts/blankLayout')

@section('title', 'Register Basic - Pages')

@section('page-style')
@vite([
  'resources/assets/vendor/scss/pages/page-auth.scss'
])
@endsection


@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <!-- Register Card -->
      <div class="card px-sm-6 px-0">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center mb-6">
            <a href="{{url('/')}}" class="app-brand-link gap-2">
              <span class="app-brand-logo demo">@include('_partials.macros',["width"=>150,"withbg"=>'var(--bs-primary)'])</span>
              <span class="app-brand-text demo text-heading fw-bold">{{config('variables.templateName')}}</span>
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-1">Adventure starts here 🚀</h4>
          <p class="mb-6">Make your app management easy and fun!</p>

         <div id="div_qrcode">
  <h4 class="mb-1">Set up Two-Factor Authentication</h4>
  <p class="mb-6">Scan this QR code using Google Authenticator.</p>

  <div class="text-center mb-6">
    {!! $QR_Image !!}
  </div>

  <button type="button" class="btn btn-primary d-grid w-100" onclick="completeReg()">
    Continue
  </button>
</div>

<div id="div_otp" style="display:none;">
  <h4 class="mb-1">Enter Verification Code</h4>
  <p class="mb-6">Enter the 6-digit code from Google Authenticator.</p>

  <form id="frmOTP" method="POST">
    @csrf

    <div class="mb-6">
      <label for="login_otp" class="form-label">Verification Code</label>
      <input type="text" class="form-control" id="login_otp" name="login_otp" maxlength="6" required>
    </div>

    <button type="submit" class="btn btn-primary d-grid w-100">
      Verify & Login
    </button>
  </form>
</div>

            <div class="my-8">
              <div class="form-check mb-0 ms-2">
                <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                <label class="form-check-label" for="terms-conditions">
                  I agree to
                  <a href="javascript:void(0);">privacy policy & terms</a>
                </label>
              </div>
            </div>
            <button class="btn btn-primary d-grid w-100">
              Sign up
            </button>
          </form>

          <p class="text-center">
            <span>Already have an account?</span>
            <a href="{{url('auth/login-basic')}}">
              <span>Sign in instead</span>
            </a>
          </p>
        </div>
      </div>
      <!-- Register Card -->
    </div>
  </div>
</div>

<script>
function completeReg() {
  document.getElementById('div_qrcode').style.display = 'none';
  document.getElementById('div_otp').style.display = 'block';
  document.getElementById('login_otp').focus();
}

document.addEventListener('submit', function(e) {
  if (e.target.id !== 'frmOTP') return;

  e.preventDefault();

  fetch("{{ route('postLogin2FA') }}", {
    method: "POST",
    headers: {
      "X-CSRF-TOKEN": "{{ csrf_token() }}",
      "Accept": "application/json"
    },
    body: new FormData(e.target)
  })
  .then(response => response.json())
  .then(data => {
    alert(data.message);

    if (data.redirect_url) {
      window.location.href = data.redirect_url;
    }
  });
});
</script>

@endsection
