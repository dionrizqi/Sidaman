<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIDAMAN </title>
    <link href="{{ url('asset/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('asset/fonts/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ url('asset/css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ url('asset/css/custom.css') }}" rel="stylesheet">
    <link href="{{ url('asset/css/icheck/flat/green.css') }}" rel="stylesheet">
    <script src="{{ url('asset/js/jquery.min.js') }}"></script>
    <!-- <script>
        localStorage.clear();
        localStorage.setItem('modalRelatedContent', 0);
    </script> -->
    
</head>

<body style="background-image:url({{url('asset/images/bg.png')}});">

    <div class="">


        <div id="wrapper">
            <div id="login" class="animate shake">
                <section class="login_content">
                    <img src='asset/images/relihr.png' style='width:200;height:200px;'>
                    <h3></h3>
                    <br>
                    <h1>SIDAMAN</h1>
                    <H5>SISTEM INFORMASI SUMBER DAYA MANUSIA</H5>
                    <form method="post" action="{{ url('/login') }}">
                        @csrf
                        <H1>LOGIN</h1>

                        <div>

                            <input type="text" name="user" class="form-control" placeholder="Username" required="" />
                        </div>
                        <div>
                            <input type="password" name="pass" class="form-control" placeholder="Password" required="" />
                        </div>
                        <div>
                            <input type="submit" class="btn btn-primary submit" value="Login">

                        </div>
                        <div class="clearfix"></div>
                        <div class="separator">
                            <br />
                            <div>
                                <p>&copy; Copyright <?php echo date('Y'); ?>, SIDAMAN </p>
                            </div>
                        </div>
                    </form>
                    <!-- form -->
                </section>
                <!-- content -->
            </div>

        </div>
    </div>

</body>

</html>