<!DOCTYPE html>
<html lang="en">

<head>

    <title>JKR Hulu Langat</title>
    <!-- HTML5 Shim and Respond.js IE11 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 11]>
  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
  <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
  <![endif]-->
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description"
        content="Elite Able Bootstrap admin template made using Bootstrap 4 and it has huge amount of ready made feature, UI components, pages which completely fulfills any dashboard needs." />
    <meta name="keywords"
        content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, Elite Able, Elite Able bootstrap admin template">
    <meta name="author" content="Phoenixcoded" />

    <!-- Favicon icon -->
    <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon">
    <!-- fontawesome icon -->
    <link rel="stylesheet" href="../assets/fonts/fontawesome/css/fontawesome-all.min.css">
    <!-- animation css -->
    <link rel="stylesheet" href="../assets/plugins/animation/css/animate.min.css">

    <!-- vendor css -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Add your CSS here -->
    <style>
        body {
            background-image: url('{{ asset('assets/images/mbip.jpeg') }}') !important;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            margin: 0;
        }

        .blur-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset('assets/images/bg-jkr.webp') }}');
            background-size: cover;
            background-position: center;
            filter: blur(1px); /* Adjust blur intensity */
            z-index: 1; /* Behind the content */
        }

        .auth-wrapper {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 5px;
            max-width: 1000px;
            position: relative;
            z-index: 2; /* Above the blurred background */
        }

        .auth-content {
            /* Custom styles here */
            width: 500px; /* Example padding */
            padding: 20px;
            /* Add any additional styles you need */
        }

    </style>


</head>
<body>
    <!-- [ signin-img-slider ] start -->
    <div class="auth-wrapper">
        <div class="blur-background"></div> <!-- Blurred background -->
        <div class="login-container">
            <div class="auth-content container">
                <!-- <div class="card"> -->
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="card-body">

                                @if ($message = Session::get('success'))
                                    <div class="alert alert-success" role="alert">
                                        {{ $message }}
                                    </div>
                                @endif

                                @if ($message = Session::get('error'))
                                    <div class="alert alert-danger" role="alert">
                                        {{ $message }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div style="text-align:center">
                                    <img src="../assets/images/logo-jkr.png" alt=""
                                    class="img-fluid bd-placeholder-img bd-placeholder-img-lg" style="width: 90px; height: auto;">
                                </div>
                                <h3 style="text-align:center">Sistem Pengurusan Maklumat</h3>
                                <h3 style="text-align:center">JKR Hulu Langat</h3>
                                <!-- <h4 class="mb-3 f-w-400">Login into your account</h4> -->
                                <br><br>

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="feather icon-mail"></i></span>
                                        </div>
                                        <input id="username" type="username"
                                            class="form-control @error('username') is-invalid @enderror" name="username"
                                            value="{{ old('username') }}" required autocomplete="username" autofocus>

                                        @error('username')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="feather icon-lock"></i></span>
                                        </div>
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror" name="password"
                                            required autocomplete="current-password">

                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 text-left">
                                            <a class="small" style="float-right" href="{{ route('register') }}">Register New Account?</a>
                                        </div>
                                        <div class="col-md-6 text-right">
                                            <button class=" small btn btn-primary mb-4">Login</button>
                                        </div>
                                    </div>

                                </form>
                                
                                {{-- <p class="mb-2 text-muted">Forgot password? <a href="auth-reset-password.html"
                                        class="f-w-400">Reset</a></p>
                                <p class="mb-0 text-muted">Don’t have an account? <a href="{{route('register')}}"
                                        class="f-w-400">Signup</a></p> --}}
                            </div>
                        </div>
                        
                    </div>
                <!-- </div> -->
            </div>
        </div>
    </div>
    <!-- [ signin-img-slider ] end -->

    <!-- Required Js -->
    <script src="../assets/js/vendor-all.min.js"></script>
    <script src="../assets/plugins/bootstrap/js/bootstrap.min.js"></script>

</body>

</html>
