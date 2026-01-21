@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <h1 class="text-center mb-4">Employee Management</h1>

    <div class="row">
        <!-- Employee Form -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    Add Employee
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('employees.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Employee Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Employee DOB</label>
                            <input type="date" class="form-control" name="dob" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Employee Phone</label>
                            <input type="text" class="form-control" name="phone" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Add Employee
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    Employee List
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>DOB</th>
                                <th>Phone</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>{{ $employee->id }}</td>
                                    <td>{{ $employee->emp_name }}</td>
                                    <td>{{ $employee->dob }}</td>
                                    <td>{{ $employee->emp_phone }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('employees.edit', $employee->id) }}" class="text-success me-2">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee->id) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-link p-0 text-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No employees found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .bi-pencil {
        font-size: 18px;
    }
    .bi-trash-fill {
        font-size: 18px;
    }
</style>
@endpush
