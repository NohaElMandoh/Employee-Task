@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Departments</h2>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">+ Add Department</a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Name</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($departments as $dept)
            <tr>
                <td>{{ $dept->id }}</td>
                <td>{{ $dept->name }}</td>
                <td>
                    <a href="{{ route('departments.edit', $dept) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this department?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-3">
    {{ $departments->links('pagination::bootstrap-5') }}
</div>
@endsection
