@extends('Templates.layouts')
@section('content')

<style>
    body {
        background: #0d0d0d;
        font-family: 'Inter', sans-serif;
    }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 80px;
        position: relative;
        color: #fff;
    }

    .welcome-text {
        font-size: 70px;
        font-weight: 700;
        line-height: 1.1;
    }

    .skip-btn {
        border: 2px solid #fff;
        padding: 8px 22px;
        margin-top: 25px;
        display: inline-block;
        font-weight: 600;
        border-radius: 8px;
        transition: 0.3s;
    }
    .skip-btn:hover {
        background: #fff;
        color: #000;
    }

    /* Login Card */
    .login-card {
        width: 420px;
        padding: 40px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 18px;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .login-title {
        font-size: 32px;
        font-weight: 700;
    }
    .input-box {
        background: transparent;
        border: 1px solid #555;
        color: #fff;
        height: 48px;
    }
    .input-box::placeholder {
        color: #bbb;
    }

    .login-btn {
        height: 48px;
        border: none;
        width: 100%;
        font-size: 18px;
        font-weight: 600;
        border-radius: 8px;
        background: linear-gradient(to right, #4B84FF, #9C27B0);
        color: #fff;
    }

    .social-icons img {
        width: 34px;
        margin: 0 8px;
        cursor: pointer;
        transition: 0.3s;
    }
    .social-icons img:hover {
        transform: scale(1.1);
    }

    /* Gradient Background Elements */
    .circle1, .circle2 {
        position: absolute;
        border-radius: 50%;
        filter: blur(40px);
        opacity: 0.6;
    }
    .circle1 {
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, #8a00ff, #4000c7);
        right: 420px;
        top: 80px;
    }
    .circle2 {
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, #9C27B0, #4B84FF);
        right: 120px;
        bottom: 80px;
    }
</style>

<div class="login-wrapper">

    <!-- Gradient Circles -->
    <div class="circle1"></div>
    <div class="circle2"></div>

    <!-- Left Text Section -->
    <div>
        <div class="welcome-text">Register Here ...!</div>
        
    </div>

    <!-- Right Login Card -->
    <div class="login-card">
        <div class="login-title">Register</div>
        <div class="mb-3 text-secondary">Unlock your journey!</div>

        <form action="{{ route('store') }}" method="POST">
            @csrf
 <label class="fw-semibold">Name</label>
            <input type="text" class="form-control input-box mb-3" name="name" placeholder="Enter name">
            @error('name')<small class="text-danger">{{ $message }}</small>@enderror

            <label class="fw-semibold">Username</label>
            <input type="text" class="form-control input-box mb-3" name="email" placeholder="Enter email">
            @error('email')<small class="text-danger">{{ $message }}</small>@enderror

            <label class="fw-semibold">Password</label>
            <input type="password" class="form-control input-box mb-2" name="password" placeholder="Password">
            @error('password')<small class="text-danger">{{ $message }}</small>@enderror

            <div class="d-flex justify-content-between mb-3">
                <div>
                    <input type="checkbox" id="remember">
                    <label for="remember">Remember me</label>
                </div>
                
            </div>

            <button class="login-btn">Register</button>


            
        </form>
    </div>

</div>

@endsection
