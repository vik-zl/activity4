@extends('layouts.main')

@section('title', 'Student List')

@section('content')
    @if(session('success'))
        <div class="alert alert-success mb-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Student List</h1>
            <p class="text-muted mb-0">Manage all student records from one place.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add New Student</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="fw-semibold">ID</th>
                        <th class="fw-semibold">First Name</th>
                        <th class="fw-semibold">Last Name</th>
                        <th class="fw-semibold">Email</th>
                        <th class="fw-semibold">Phone</th>
                        <th class="fw-semibold text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->first_name }}</td>
                            <td>{{ $student->last_name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No students found yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
@endsection
