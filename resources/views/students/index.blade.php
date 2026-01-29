@extends('layouts.app')
@section('content')

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>Student List</h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Enrollment </th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr id="student-row-{{ $student->id }}">
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->enrollment_number }}</td>
                    <td>
                        <a style="float:left; margin-right:3px;" href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                       <form method="POST" action="{{ route('students.destroy', $student) }}" >
                         @csrf
                    @method('DELETE')
                        <button class="btn btn-sm btn-danger" data-id="{{ $student->id }}" onclick="return confirm('Delete this event?')">
                            Delete
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No student records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
