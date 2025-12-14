@extends('Templates.layouts')

@section('content')
<style>
    body {
        background: #9ca3af;
    }

    .hero-section {
        background: linear-gradient(135deg, #0f172a, #020617);
        border-radius: 20px;
        padding: 60px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-top: 50px;
    }

    .hero-title span {
        color: #6366f1;
    }

    .hero-btn {
        border-radius: 30px;
        padding: 10px 25px;
    }

    .profile-wrapper {
        position: relative;
        width: 220px;
        height: 220px;
    }

    .profile-img {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        position: absolute;
        top: 30px;
        left: 30px;
        z-index: 2;
    }

    .circle-bg {
        width: 220px;
        height: 220px;
        border-radius: 50%;
        border: 2px solid #6366f1;
        position: absolute;
        top: 0;
        left: 0;
    }

    .circle-accent {
        width: 40px;
        height: 40px;
        background: #22d3ee;
        border-radius: 50%;
        position: absolute;
        bottom: 20px;
        right: 20px;
    }
</style>

<div class="container">
    <div class="hero-section">
        <div class="row align-items-center">
            
            <!-- LEFT CONTENT -->
            <div class="col-md-7">
                <h1 class="hero-title">
                    Welcome, <span>{{ Auth::guard('employees')->user()->name }}</span>
                </h1>
                <p class="mt-3 text-light opacity-75">
                    Employee Dashboard – manage your profile and access system features.
                </p>

                <div class="mt-4">
                    <a href="{{ route('emp.profile') }}" class="btn btn-primary hero-btn me-2">
                        View Profile
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-danger hero-btn">
                        Logout
                    </a>
                </div>
            </div>

            <!-- RIGHT PROFILE -->
            <div class="col-md-5 d-flex justify-content-center mt-4 mt-md-0">
                <div class="profile-wrapper">
                    <div class="circle-bg"></div>
                    <img src="https://i.pravatar.cc/300" class="profile-img" alt="profile">
                    <div class="circle-accent"></div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
