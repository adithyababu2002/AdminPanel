@extends('Templates.layouts')

@section('content')
<style>
    body {
        background-color: #9ca3af;
    }

    .detail-card {
        background: linear-gradient(135deg, #020617, #0f172a);
        border-radius: 20px;
        padding: 45px;
        margin-top: 60px;
        color: #fff;
        box-shadow: 0 25px 60px rgba(0,0,0,0.35);
    }

    .detail-title span {
        color: #6366f1;
    }

    .detail-item {
        padding: 14px 0;
        border-bottom: 1px solid #1e293b;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #c7d2fe;
        font-weight: 500;
    }

    .detail-value {
        font-size: 1.05rem;
    }

    .btn-rounded {
        border-radius: 30px;
        padding: 10px 26px;
        font-weight: 500;
    }
</style>

<div class="container">

    <!-- TOP ACTION -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <h4 class="text-dark fw-bold">Employee Details</h4>
        <a href="{{ route('employee.index') }}" class="btn btn-success btn-rounded">
            ← Back to List
        </a>
           <a href="{{ route('logout') }}" class="btn btn-danger hero-btn">
                        Logout
                    </a>
    </div>

    <!-- DETAIL CARD -->
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="detail-card">

                <h2 class="detail-title mb-4">
                    {{ $employee->name }}
                </h2>

                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $employee->email }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Occupation</div>
                    <div class="detail-value">{{ $employee->occupation }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Salary</div>
                    <div class="detail-value">₹ {{ $employee->salary }}</div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
