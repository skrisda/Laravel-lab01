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
    <div class="row py-3 ms-2 me-2">
        @auth('admin')
        <div class="col fw-bold">
            สวัสดี คุณ {{ Auth::guard('admin')->user()->admin_id }}  
        </div> 
        @endauth
        <div class="col text-end">
            <button class="btn btn-light" style="background-color: maroon;">
                <i class="fa fa-home me-1" style="color:white;"></i>             
                <a class="link" href="#">รายการยืมทั้งหมด</a>
            </button>   
            <button class="btn btn-light" style="background-color: navy;">
                <i class="fa fa-home me-1" style="color:white;"></i>             
                <a class="link" href="#"> </a>
            </button>         
            <button class="btn btn-light" style="background-color: purple;">
                <i class="fa fa-pencil me-1" style="color:white;"></i>             
                <a class="link" href="#"> </a>
            </button>        
            <button class="btn btn-light" style="background-color: darkgreen;">
                <i class="fa fa-lock me-1" style="color:white;"></i>       
                <a class="link" href="#"> </a>
            </button>
            @auth('admin')
            <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-dark" style="background-color: darkred;">      
                    Logout
                </button>
            </form> 
            @endauth
        </div>
    </div>
    <div id="app">
        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>