@extends('Templates.layouts')

@section('content')
<style>
    body {
        background-color: #9ca3af;
    }

    .profile-card {
        
        padding: 45px;
        margin-top: 50px;
        color: #000;
        
    }

    .profile-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .profile-title span {
        color: #6366f1;
    }

    .profile-table th {
        width: 30%;
        color: #000;
        border-color: #1e293b;
    }

    .profile-table td {
        color: #000;
        border-color: #1e293b;
    }

    .btn-rounded {
        border-radius: 30px;
        padding: 10px 26px;
        font-weight: 500;
    }

    .btn-outline-light:hover {
        color: #020617;
        background-color: #ffff;
    }
</style>

<div class="container">

    <!-- PROFILE CARD -->
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="profile-card">

                <!-- HEADER -->
                <div class="profile-header">
                    <h3 class="profile-title mb-0">
                        My <span>Profile</span>
                    </h3>
                    <a href="{{ route('logout') }}" class="btn btn-danger btn-rounded">
                        Logout
                    </a>
                </div>

                <!-- PROFILE TABLE -->
                <div class="table-responsive">
                    <table class="table table-bordered profile-table mb-0">
                        <tr>
                            <th>Name</th>
                            <td>{{ $employee->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $employee->email }}</td>
                        </tr>
                        <tr>
                            <th>Occupation</th>
                            <td>{{ $employee->occupation }}</td>
                        </tr>
                        <tr>
                            <th>Salary</th>
                            <td>₹ {{ number_format($employee->salary) }}</td>
                        </tr>
                        <tr>
                            <th>Joined Date</th>
                            <td>{{ $employee->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
