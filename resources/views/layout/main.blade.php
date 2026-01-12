<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Home')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" >
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>
    
    <header>
        @include('layout.header')
    </header>


    <main>
        @include('layout.nav')
       
        @yield('content')
        
        
        @yield('report-content')

    </main>

    <footer>
        @include('layout.footer')
    </footer>



     <!-- jQuery -->
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha384-+fYkk7Q9bcSeREHbd62+ytQeYQGLF15aN3tNOfhXDsnTHghT/nPHeud32vmktjM1" crossorigin="anonymous"></script>
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset("js/index.js")}}"></script>
</body>
</html>