<!DOCTYPE html>
<html>
<head>
    <title>Student Portal</title>
    <meta charset="UTF-8">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" 
    rel="stylesheet"/>
</head>
<body>

    @include('layouts.navbar')
    <div class="container">
        @yield('content')
    </div>
    @include('layouts.footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
    
</body>
</html>