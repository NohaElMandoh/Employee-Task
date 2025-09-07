@extends('layouts.app')

@section('content')
<h2>Add Department</h2>

<form method="POST" action="{{ route('departments.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Department Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
