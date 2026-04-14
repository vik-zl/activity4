@extends('layouts.main')

@section('title', 'Create Student')

@section('content')
    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="alert alert-danger mb-3" role="alert">
                {{ $error }}
            </div>
        @endforeach
    @endif

    @if(session('success'))
        <div class="alert alert-success mb-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <h1 class="mb-3">Create page</h1>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="h3 text-center mb-4">Add Student</h2>

                    <form method="POST" action="{{ route('students.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="first_name">First name</label>
                                <input
                                    type="text"
                                    id="first_name"
                                    name="first_name"
                                    class="form-control"
                                    value="{{ old('first_name') }}"
                                    placeholder="First name"
                                >
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label" for="last_name">Last name</label>
                                <input
                                    type="text"
                                    id="last_name"
                                    name="last_name"
                                    class="form-control"
                                    value="{{ old('last_name') }}"
                                    placeholder="Last name"
                                >
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="email">E-mail</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="E-mail"
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="phone">Phone</label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone') }}"
                                placeholder="Phone number"
                            >
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary">Save Student</button>
                            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">View Students</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
