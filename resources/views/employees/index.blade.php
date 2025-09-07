@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Employees</h2>
        <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Add Employee</a>
    </div>
    <div class="mb-3">
    <a href="{{ route('employees.export.pdf', ['department_id' => request('department_id')]) }}" class="btn btn-danger" target="_blank">
        Export PDF
    </a>

    <a href="{{ route('employees.export.excel', ['department_id' => request('department_id')]) }}" class="btn btn-success">
        Export Excel
    </a>
</div>

    <form method="GET" action="{{ route('employees.index') }}" class="mb-3">
        <select name="department_id" class="form-select w-25 d-inline" onchange="this.form.submit()">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
    </form>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
            <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Salary</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $emp)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ $emp->department->name }}</td>
                    <td>{{ number_format($emp->salary, 2) }}</td>
                    <td>
                        <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $employees->links('pagination::bootstrap-5') }}
    </div>
@endsection