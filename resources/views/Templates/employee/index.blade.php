@extends('Templates.layouts')

@section('content')
<style>
    body {
        background-color: #9ca3af;
    }

    .page-wrapper {
        margin-top: 40px;
    }

    .action-btn {
        text-decoration: none;
        font-weight: 500;
        margin-right: 10px;
    }

    .action-btn.show {
        color: #0d6efd;
    }

    .action-btn.edit {
        color: #198754;
    }

    .action-btn.delete {
        color: #dc3545;
        background: none;
        border: none;
        padding: 0;
    }
</style>

<div class="container page-wrapper">

    <!-- TOP BAR -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Employee List</h4>
        <a href="{{ route('employee.create') }}" class="btn btn-success">
            + Create Employee
        </a>
           <a href="{{ route('logout') }}" class="btn btn-danger hero-btn">
                        Logout
                    </a>
    </div>

    <!-- SIMPLE TABLE -->
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th scope="col">SL</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Occupation</th>
                <th scope="col">Salary</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>

            @forelse($employee as $index => $employees)
                <tr>
                    <th scope="row">{{ $index + 1 }}</th>
                    <td>{{ $employees->name }}</td>
                    <td>{{ $employees->email }}</td>
                    <td>{{ $employees->occupation }}</td>
                    <td>₹ {{ $employees->salary }}</td>
                    <td>
                        <a href="{{ route('employee.show', $employees->id) }}" class="action-btn show">
                            Show
                        </a>

                        <a href="{{ route('employee.edit', $employees->id) }}" class="action-btn edit">
                            Edit
                        </a>

                        <form action="{{ route('employee.destroy', $employees->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="action-btn delete"
                                    onclick="return confirm('Are you sure you want to delete this employee?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No employees found.
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>

</div>
@endsection
