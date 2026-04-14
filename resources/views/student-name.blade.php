@extends('layouts.main')

@section('title', 'Dynamic Student Page')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="mb-3">Dynamic Route Example</h1>
                    <p class="text-muted mb-0">Student name: <span class="fw-semibold text-dark">{{ $name }}</span></p>
                </div>
            </div>
        </div>
    </div>
@endsection
