@extends('Templates.layouts')

@section('content')
<style>
    body {
        background-color: #9ca3af;
    }

    .form-card {
        background: linear-gradient(135deg, #020617, #0f172a);
        border-radius: 20px;
        padding: 50px;
        margin-top: 50px;
        color: #fff;
        box-shadow: 0 25px 60px rgba(0,0,0,0.35);
    }

    .form-card h2 span {
        color: #6366f1;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: none;
    }

    .form-control:focus {
        box-shadow: 0 0 0 2px rgba(99,102,241,0.5);
    }

    .form-label {
        font-weight: 500;
        margin-bottom: 6px;
    }

    .form-text {
        color: #cbd5f5;
    }

    .btn-rounded {
        border-radius: 30px;
        padding: 10px 26px;
        font-weight: 500;
    }

    .btn-primary {
        background: #6366f1;
        border: none;
    }

    .btn-primary:hover {
        background: #4f46e5;
    }

    .top-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>

<div class="container">

    <!-- TOP ACTION -->
    <div class="top-actions mt-4">
        <h4 class="text-dark fw-bold">Edit Employee</h4>
        <a href="{{ route('employee.index') }}" class="btn btn-success btn-rounded">
            ← List Employees
        </a>
           <a href="{{ route('logout') }}" class="btn btn-danger hero-btn">
                        Logout
                    </a>
    </div>

    <!-- FORM CARD -->
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="form-card">

                <h2 class="mb-4">
                    Update <span>Employee</span>
                </h2>

                <form action="{{ route('employee.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text"
                               class="form-control"
                               name="name"
                               value="{{ old('name', $employee->name) }}">
                        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="text"
                               class="form-control"
                               name="email"
                               value="{{ old('email', $employee->email) }}">
                        <div class="form-text">We'll never share your email.</div>
                        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Occupation</label>
                        <input type="text"
                               class="form-control"
                               name="occupation"
                               value="{{ old('occupation', $employee->occupation) }}">
                        @error('occupation')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salary</label>
                        <input type="text"
                               class="form-control"
                               name="salary"
                               value="{{ old('salary', $employee->salary) }}">
                        @error('salary')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password"
                               class="form-control"
                               name="password"
                               placeholder="Leave blank to keep current password">
                        @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-rounded">
                            Update Employee
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
