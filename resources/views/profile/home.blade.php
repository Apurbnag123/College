<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SKIT_HOME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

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

            width:500px;
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 20px 40px rgba(0,0,0,0.2);
            position:relative;
            z-index:99;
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
            height:180px;
            background:white;
            border-top-left-radius:100% 60px;
            border-top-right-radius:100% 60px;

        }

        .avatar img{

            width:70px;
            background:white;
            padding:10px;
            border-radius:10px;
            margin:15px 0;

        }



        input{

            width:100%;
            padding:10px;
            margin:8px 0;
            border:none;
            border-radius:4px;
            z-index: 99;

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

#y{
    margin-top: -10px;
}

    </style>
</head>
<body>
<div class="background"></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8" style="min-height: 700px; padding:0px;">
            <h1 style="font-size: 52px; font-family: cooper; margin-left:100px; color: #5a56d6; padding-top: 35%;">Welcome To The Login Portal</h1>
            <p style="font-size: 24px; font-family: cooper; text-align: center; color: #8f6ed5; padding-top: 10px; margin-left: -50px;">Shakuntala Krishana Institute Of Technology KD-64 <br> Bahabalpur Hawaspur Sikandra Kanpur Dehat</p>
        </div>
        <div class="col-md-4" style="min-height: 700px; padding:0px;">

            <div class="login-card">

                <div class="top-section">

                    <h2>Register</h2>

                    <div class="avatar">
                        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
                    </div>


                    <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Name -->
                            <div>
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" id="y" placeholder="Enter Name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email Address -->
                            <div class="mt-4">

                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" id="y" placeholder="Enter Email_ID" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mt-4">


                                <x-text-input id="password" class="block mt-1 w-full"
                                              type="password"
                                              name="password"
                                              required autocomplete="new-password" id="y" placeholder="Enter Password" />

                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Confirm Password -->
                            <div class="mt-4">

                                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                              type="password"
                                              name="password_confirmation" required autocomplete="new-password" id="y" placeholder="Enter Confirm Password" />

                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4" style="margin-left: -20px;  position: relative; z-index: 99;">
                                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}" style="color: black;">
                                    {{ __('Already registered?') }}
                                </a>

                                <x-primary-button class="ms-4">
                                    {{ __('Register') }}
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
