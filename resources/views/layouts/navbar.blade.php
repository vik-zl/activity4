<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-0">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand fw-semibold text-white" href="{{ url('/') }}">Student Portal</a>

        <div class="d-flex align-items-center gap-2">
            <a class="nav-link text-white px-2" href="{{ url('/') }}">Home</a>
            <a class="nav-link text-white px-2" href="{{ url('/about') }}">About</a>
            <a class="nav-link text-white px-2" href="{{ url('/student/John') }}">Dynamic</a>
            <a href="{{ route('students.create') }}" class="btn btn-light text-primary fw-semibold ms-md-2">Add Student</a>
        </div>
    </div>
</nav>
