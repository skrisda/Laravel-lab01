<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Add Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add font css -->
    <link href='https://fonts.googleapis.com/css?family=Pridi' rel='stylesheet'>
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="row py-4 shadow-sm" style="background-color: #003366;">
        <h2 class="text-center text-white">{{ config('app.name', 'Laravel') }}</h2>
    </div>    
    <div id="app">
        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>