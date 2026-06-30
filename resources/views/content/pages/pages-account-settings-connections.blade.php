@extends('layouts/contentNavbarLayout')

@section('title', 'Account settings - Pages')

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="nav-align-top">
      <ul class="nav nav-pills flex-column flex-md-row mb-6">
        <li class="nav-item"><a class="nav-link" href="{{url('pages/account-settings-account')}}"><i class="bx bx-user bx-sm me-1_5"></i> Account</a></li>
        <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="bx bx-link-alt bx-sm me-1_5"></i> Connections</a></li>
      </ul>
    </div>
    <div class="card">
      <div class="row">
        <div class="col-md-6 col-12">
          <div class="card-header">
            <h5 class="mb-1">Connected Accounts</h5>
            <p class="my-0 card-subtitle">Display content from your connected accounts on your site</p>
          </div>
          <div class="card-body">
            <div class="d-flex mb-4 align-items-center">
              <div class="flex-shrink-0">
                <img src="{{asset('assets/img/icons/brands/github.png')}}" alt="github" class="me-4" height="32">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-7">
                  <h6 class="mb-0">Github</h6>
                  <small>Manage your Git repositories</small>
                </div>
                <div class="col-5 text-end mt-sm-0 mt-2">
                  <a href="https://github.com" target="_blank" class="btn btn-icon btn-outline-secondary"><i class='bx bx-link bx-md'></i></a>
                </div>
              </div>
            </div>
            <div class="d-flex mb-4 align-items-center">
              <div class="flex-shrink-0">
                <img src="{{asset('assets/img/icons/brands/gitlab.png')}}" alt="gitlab" class="me-4" height="32" width="32" style="object-fit: contain;">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-7">
                  <h6 class="mb-0">GitLab</h6>
                  <small>Manage your Git repositories</small>
                </div>
                <div class="col-5 text-end mt-sm-0 mt-2">
                  <a href="https://gitlab.com" target="_blank" class="btn btn-icon btn-outline-secondary"><i class='bx bx-link bx-md'></i></a>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <div class="flex-shrink-0">
                <img src="{{asset('assets/img/icons/brands/gmail.png')}}" alt="gmail" class="me-4" height="32" width="32" style="object-fit: contain;">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-7">
                  <h6 class="mb-0">Gmail</h6>
                  <small>Email management</small>
                </div>
                <div class="col-5 text-end mt-sm-0 mt-2">
                  <a href="https://mail.google.com" target="_blank" class="btn btn-icon btn-outline-secondary"><i class='bx bx-link bx-md'></i></a>
                </div>
              </div>
            </div>

            <!-- /Connections -->
          </div>
        </div>
        <div class="col-md-6 col-12">
          <div class="card-header">
            <h5 class="mb-1">Social Accounts</h5>
            <p class="my-0 card-subtitle">Display content from social accounts on your site</p>
          </div>
          <div class="card-body">
            <!-- Social Accounts -->
            <div class="d-flex mb-4 align-items-center">
              <div class="flex-shrink-0">
                <img src="{{asset('assets/img/icons/brands/facebook.png')}}" alt="facebook" class="me-4" height="32">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-7">
                  <h6 class="mb-0">Facebook</h6>
                  <small>Connect to Facebook</small>
                </div>
                <div class="col-5 text-end mt-sm-0 mt-2">
                  <a href="https://www.facebook.com" target="_blank" class="btn btn-icon btn-outline-secondary"><i class='bx bx-link bx-md'></i></a>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <div class="flex-shrink-0">
                <img src="{{asset('assets/img/icons/brands/viber.png')}}" alt="viber" class="me-4" height="32">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-7">
                  <h6 class="mb-0">Viber</h6>
                  <small>Messaging app</small>
                </div>
                <div class="col-5 text-end mt-sm-0 mt-2">
                  <a href="https://www.viber.com" target="_blank" class="btn btn-icon btn-outline-secondary"><i class='bx bx-link bx-md'></i></a>
                </div>
              </div>
            </div>

            <!-- /Social Accounts -->
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
