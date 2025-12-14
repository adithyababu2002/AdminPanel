@extends('Templates.layouts')

@section('content')
<style>
    body {
        background-color: #9ca3af;
    }

    .dashboard-hero {
        background: linear-gradient(135deg, #020617, #0f172a);
        border-radius: 22px;
        padding: 70px 60px;
        margin-top: 60px;
        color: #ffffff;
        box-shadow: 0 25px 60px rgba(0,0,0,0.3);
    }

    .dashboard-hero h1 span {
        color: #6366f1;
    }

    .dashboard-btn {
        border-radius: 30px;
        padding: 12px 28px;
        font-weight: 500;
    }

    .dashboard-btn-danger {
        background: #ef4444;
        border: none;
    }

    .dashboard-btn-danger:hover {
        background: #dc2626;
    }

    .profile-circle {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        border: 2px solid #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        position: relative;
    }

    .profile-circle img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
    }

    .accent-dot {
        width: 35px;
        height: 35px;
        background: #22d3ee;
        border-radius: 50%;
        position: absolute;
        bottom: 20px;
        right: 10px;
    }
</style>

<div class="container">
    <div class="dashboard-hero">
        <div class="row align-items-center">
            
            <!-- LEFT CONTENT -->
            <div class="col-md-7">
                <h1>
                    Welcome, <span>{{ Auth::user()->name }}</span>
                </h1>
                <p class="mt-3 text-white-50">
                    Admin Dashboard – manage employees and system operations.
                </p>

                <div class="mt-4">
                    <a href="{{ route('employee.create') }}" class="btn btn-success dashboard-btn me-3">
                        + Create Employee
                    </a>
                    <a href="{{ route('logout') }}" class="btn dashboard-btn dashboard-btn-danger">
                        Logout
                    </a>
                </div>
            </div>

            <!-- RIGHT PROFILE -->
            <div class="col-md-5 text-center mt-4 mt-md-0">
                <div class="profile-circle">
                    <img src="https://i.pravatar.cc/300" alt="profile">
                    <div class="accent-dot"></div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
