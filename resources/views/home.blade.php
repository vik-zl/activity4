@extends('layouts.main')

@section('title', 'Home | Student Portal')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h1 class="display-5 fw-normal text-dark mb-3">Welcome to Student Records Portal</h1>
                    <p class="lead text-muted mb-4">This system allows staff to manage student records.</p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('students.index') }}" class="btn btn-primary">View Students</a>
                        <a href="{{ route('students.create') }}" class="btn btn-outline-primary">Add a Student</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
