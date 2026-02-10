<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Kasir</title> 
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}"> 
</head> 
<body> 
    @include('includes.navbar') 
 
    <div class="container mt-4"> 
        @yield('content') 
    </div> 
 
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script> 
</body> 
</html>