<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIDAMAN </title>

    <!-- <script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pace-js@latest/pace-theme-default.min.css"> -->
    <link href="{{ url ('asset/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="{{ url ('asset/fonts/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ url ('asset/css/animate.min.css') }}" rel="stylesheet">

    <!-- Custom styling plus plugins -->
    <?php if (session()->get('level') == 'emp') { ?>
        <link href="{{ url ('asset/css2/css/custom.css') }}" rel="stylesheet">
        <style>
            .top_spasi{
                margin-top: 2%;
            }
        </style>
    <?php } else { ?>
        <link href="{{ url ('asset/css/custom.css') }}" rel="stylesheet">
    <?php } ?>
    <link href="{{ url ('asset/css/icheck/flat/green.css') }}" rel="stylesheet">
    <!-- editor -->
    <link href="https://netdna.bootstrapcdn.com/font-awesome/3.0.2/css/font-awesome.css" rel="stylesheet">
    <!-- <link href="//netdna.bootstrapcdn.com/bootstrap/3.0.0/css/bootstrap-glyphicons.css" rel="stylesheet"> -->

    <link href="{{ url ('asset/css/editor/external/google-code-prettify/prettify.css') }}" rel="stylesheet">
    <link href="{{ url ('asset/css/editor/index.css') }}" rel="stylesheet">
    <!-- select2 -->
    <link href="{{ url ('asset/css/select/select2.min.css') }}" rel="stylesheet">
    <!-- switchery -->
    <link rel="stylesheet" href="{{ url ('asset/css/switchery/switchery.min.css') }}" />

    <!-- <script src="{{ url ('asset/js/jquery.min.js') }}"></script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ url ('asset/js/nprogress.js') }}"></script>


    <script type="text/javascript">
        $(document).ready(function() {
            // $('#form_add').css("border", "3px solid #333");

            $('#add').click(function() {
                // $('#form_add').show(1000);
            });
        });
    </script>


    @yield('head_ex')

    <!-- page content -->
    <script>
        $(document).ready(function() {
            $("#form_add").css("display", "none");
            $("#add").click(function() {
                // if($("#form_add").css("display") == "none"){

                // }
                $("#form_add").fadeToggle(1000);
                $("#btn-submit").html("Submit");
                $("#uniqid").val("");
            });
        });
    </script>
</head>

<body class="nav-md">
    <div class="container body">
        <div class="main_container">