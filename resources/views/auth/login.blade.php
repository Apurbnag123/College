<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SKIT_LOGIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#eaeaea;
            overflow:hidden;
        }

        /* BACKGROUND SHAPES */

        .background{
            position:absolute;
            width:102%;
            height:100%;
            background: linear-gradient(135deg,#8f6ed5,#5a56d6);
            clip-path: ellipse(70% 60% at 100% 0%);
        }

        /* LOGIN CARD */

        .login-card{

            width:400px;
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 20px 40px rgba(0,0,0,0.2);
            position:relative;
            z-index:2;
            margin-left: 10%;
            margin-top: 10%;

        }

        /* TOP PURPLE PART */

        .top-section{
            background: linear-gradient(180deg,#8f6ed5,#6a63d8);
            padding:40px 25px 60px;
            text-align:center;
            color:white;
            position:relative;

        }

        /* WAVE EFFECT */

        .top-section::after{

            content:"";
            position:absolute;
            bottom:-40px;
            left:0;
            width:100%;
            height:250px;
            background:white;
            border-top-left-radius:100% 60px;
            border-top-right-radius:100% 60px;

        }

        .avatar img{

            width:100px;
            padding:10px;
            border-radius:10px;
            margin-top: -10px;


        }

        input{

            width:100%;
            padding:10px;
            margin:8px 0;
            border:none;
            border-radius:4px;

        }

        .forgot{

            font-size:12px;
            margin-top:5px;
        }

        /* BOTTOM SECTION */

        .bottom-section{

            padding:50px 25px 25px;
            text-align:center;

        }

        button{

            width:90%;
            border:none;
            border-radius:6px;
            background:linear-gradient(90deg,#8f6ed5,#5a56d6);
            color:white;
            font-size:16px;
            cursor:pointer;
            box-shadow:0 8px 20px rgba(0,0,0,0.2);

        }

        .help{

            margin-top:15px;
            font-size:12px;
            color:#777;

        }



    </style>
</head>
<body>
<div class="background"></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8" style="min-height: 700px; padding:0px;">
             <a href="/"><i class="fa fa-home" style="font-size: 40px; color: #8f6ed5; margin: 30px;"></i></a>
            <h1 style="font-size: 160px; font-family: cooper; color: #5a56d6; margin-left: 20px; margin-top: 200px;">SKIT</h1>
            {{--            <img src="\images\logo.png" id="image">--}}
            <h1 style="font-size: 52px; font-family: cooper; margin-left:40px; color: #5a56d6;">Welcome To The Login Portal</h1>
            <label style="font-size: 20px; font-family: Serif; margin-left: 50px; color: #5a56d6; font-weight: 800; margin-top: 50px;">+91 78000 48009</label>
            <a href="http://www.gmail.com"><label style="font-size: 20px; font-family: Serif; margin-left: 430px; color: #5a56d6; font-weight: 800; margin-top: 100px;">skitkd64@gmail.com</label></a>
        </div>
        <div class="col-md-4" style="min-height: 700px; padding:0px;">

            <div class="login-card">

                <div class="top-section">

                    <h2 style="font-family: cooper; font-size: 30px; margin-left: -70%; opacity: 75%;">Login</h2>

                    <div class="avatar">
                        <img src="\images\logo.png">
                    </div>


                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mt-4">
                            <x-input-label for="password" :value="__('Password')"  />

                            <x-text-input id="password" class="block mt-1 w-full"
                                          type="password"
                                          name="password"
                                          required autocomplete="current-password" />

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember Me -->
                        <div class="block mt-4" style="position: relative; z-index: 99;">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400" style="color: black;">{{ __('Remember me') }}</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-4" style="margin-left: -20px;  position: relative; z-index: 99;">
                            @if (Route::has('password.request'))
                                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                                    {{ __('Forgot your password?') }}
                                </a>
                            @endif

                            <x-primary-button class="ms-3">
                                {{ __('Log in') }}
                            </x-primary-button>
                        </div>
                    </form>


                </div>

            </div>
        </div>
    </div>
</div>
</body>
</html>
