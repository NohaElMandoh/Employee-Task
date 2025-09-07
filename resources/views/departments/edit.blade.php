@extends('layouts.app')

@section('content')
<h2>Edit Department</h2>

<form method="POST" action="{{ route('departments.update', $department) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Department Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $department->name) }}">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
