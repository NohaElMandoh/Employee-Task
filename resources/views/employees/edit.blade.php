@extends('layouts.app')

@section('content')
<h2>Edit Employee</h2>

<form method="POST" action="{{ route('employees.update', $employee) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $employee->name) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email', $employee->email) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Department</label>
        <select name="department_id" class="form-select" required>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ $dept->id == $employee->department_id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Salary</label>
        <input type="number" name="salary" class="form-control" required value="{{ old('salary', $employee->salary) }}">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
