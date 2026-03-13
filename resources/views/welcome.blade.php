<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SKIT_HOME</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<style>



    .banner{
        position:relative;
        width:101.8%;
        height:732px;
        background: linear-gradient(90deg,#0b0c7a,#001a88);
        overflow:hidden;
        margin-left: -15px;
7
    }

    /* Left abstract shape */
    .shape{
        position:absolute;
        left:-80px;
        bottom:-50px;
        width:350px;
        height:350px;
        background: radial-gradient(circle at 30% 30%, #ff3acb, #6a00ff);
        border-radius:50%;
    }

    /* circles */
    .circle{
        position:absolute;
        background: radial-gradient(circle,#ff3acb,#6a00ff);
        border-radius:50%;
    }

    .c1{
        width:40px;
        height:40px;
        left:220px;
        top:80px;
    }

    .c2{
        width:20px;
        height:20px;
        left:270px;
        top:60px;
    }

    .c3{
        width:25px;
        height:25px;
        left:260px;
        top:120px;
    }


</style>
    </head>
    <body>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else

    @endif
 <div class="container-fluid">

<div class="button" style="position: absolute; z-index: 99; margin-top: 3%; margin-left: 77%;">
     @if (Route::has('login'))
         <nav class="flex items-center justify-end gap-4">
             @auth
                 <a href="{{ url('/dashboard') }}"
                     class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                 >
                     Dashboard
                 </a>
             @else
                 <a
                     href="{{ route('login') }}"
                     class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                 >
                     Log in
                 </a>

                 @if (Route::has('register'))
                     <a
                         href="{{ route('register') }}"
                         class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                         Register
                     </a>
                 @endif
             @endauth
         </nav>
     @endif
</div>

            <div class="banner">
                <div class="shape"></div>
                <div class="circle c1"></div>
                <div class="circle c2"></div>
                <div class="circle c3"></div>
            </div>
     <div class="logo" style="position: absolute; display: flex; margin-top: -46%; height: 100px; width: 100px; margin-left: 20px;">
         <img src="images\logo.png">
     </div>

     <div class="text" style="position: absolute; margin-top: -30%; margin-left: 50%;">
         <h1 style="font-size: 160px; font-family: cooper; color: #e91e63; margin-left: -110px;">SKIT</h1><br>
         <p style="font-size: 60px; font-family: cooper; color: #e91e63; margin-left: -100px; margin-top: -20px;">Welcome To Login Portal</p><br><br><br>
         <a href="#" style="font-size: 30px; color: greenyellow; font-family: Serif; margin-left: -100px;">+91 78000 48009</a>
         <a href="http://www.gmail.com" style="font-size: 30px; color: greenyellow; font-family: Serif; margin-left: 280px;">skitkd64@gmail.com</a>
     </div>

    </div>
    </body>
</html>
