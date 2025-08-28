@extends('template.main')

@section('content')

<br>
<br>
<br>
<div class="container">
    <div id="myCarousel" class="carousel slide" data-ride="carousel">
        <!-- Indicators -->
        <ol class="carousel-indicators">
            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#myCarousel" data-slide-to="1"></li>
            <li data-target="#myCarousel" data-slide-to="2"></li>
        </ol>

        <!-- Wrapper for slides -->
        <div class="carousel-inner">
            <div class="item active">
                <img src="{{ url('asset/slider/slider1.jpg') }}" alt="slider1" style="width:100%;">
            </div>

            <div class="item">
                <img src="{{ url('asset/slider/slider2.jpg') }}" alt="slider2" style="width:100%;">
            </div>

            <div class="item">
                <img src="{{ url('asset/slider/slider3.png') }}" alt="slider3" style="width:100%;">
            </div>
        </div>

        <!-- Left and right controls -->
        <a class="left carousel-control" href="#myCarousel" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="right carousel-control" href="#myCarousel" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</div>
<!-- top tiles -->
<div class="row tile_count">
    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
        <div class="left"></div>
        <div class="right">
            <span class="count_top"><i class="fa fa-clock-o"></i> Tahun</span>
            <div class="count">
                <?= date('Y'); ?>
            </div>

        </div>
    </div>
    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
        <div class="left"></div>
        <div class="right">
            <span class="count_top"><i class="fa fa-clock-o"></i> Leave </span>
            <div class="count">
                0
            </div>

        </div>
    </div>
    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
        <div class="left"></div>
        <div class="right">
            <span class="count_top"><i class="fa fa-user"></i> Presency </span>
            <div class="count green">
                0
            </div>

        </div>
    </div>
    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
        <div class="left"></div>
        <div class="right">
            <span class="count_top"><i class="fa fa-user"></i> Absency
            </span>
            <div class="count">
                0
            </div>
        </div>
    </div>

    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
        <div class="left"></div>
        <div class="right">
            <span class="count_top"><i class="fa fa-user"></i> Availaible
            </span>
            <div class="count">0

            </div>
        </div>
    </div>

</div>
<!-- /top tiles -->

<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-dashboard"></i> SIDAMAN <small>SISTEM INFORMASI SUMBERDAYA MANUSIA</small></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up hidden"></i></a>
                    </li>

                    <li><a class="close-link"><i class="fa fa-close hidden"></i></a>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">

                <div class="col-md-6 col-lg-6 col-sm-7">
                    <!-- blockquote -->
                    <blockquote>
                        <p>Selamat datang di SIDAMAN</p>
                        <p>{{ session()->get('username'); }}</p>
                        <img src="{{ url('asset/images/relihr.png') }}" alt="Avatar" style="width:60%;float:left;margin-right:10px;">
                        </br>
                        <P> </p>
                        <P> </p>
                        <P> </p>
                        <p>Aplikasi ini berfungsi untuk pencatatan Administarasi HR, GA, IT </p>
                        <P> </p>
                        <P> </p>
                        <P> </p>

                        <p>{{ session()->get('username'); }}</p>
                    </blockquote>
                </div>
                <div class="col-md-6 col-lg-6 col-sm-5">
                    <div class="x_content">
                        <ul class="list-unstyled timeline">
                            <li>
                                <div class="block">
                                    <div class="tags">
                                        <a href="media.php?module=profile" class="tag">
                                            <span>profile</span>
                                        </a>
                                    </div>
                                    <div class="block_content">
                                        <h2 class="title">
                                            <a>Profile </a>
                                        </h2>
                                        <div class="byline">
                                            <span>&nbsp;</span></a>
                                        </div>

                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="block">
                                    <div class="tags">
                                        <a href="media.php?module=leave" class="tag">
                                            <span>Leave</span>
                                        </a>
                                    </div>
                                    <div class="block_content">
                                        <h2 class="title">
                                            <a>Leave </a>
                                        </h2>
                                        <div class="byline">
                                            <span>&nbsp;</span></a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="block">
                                    <div class="tags">
                                        <a href="media.php?module=request" class="tag">
                                            <span>Request</span>
                                        </a>
                                    </div>
                                    <div class="block_content">
                                        <h2 class="title">
                                            <a>Request </a>
                                        </h2>
                                        <div class="byline">
                                            <span>&nbsp;</span></a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="block">
                                    <div class="tags">
                                        <a href="media.php?module=lapakhir" class="tag">
                                            <span>Report</span>
                                        </a>
                                    </div>
                                    <div class="block_content">
                                        <h2 class="title">
                                            <a>Report</a>
                                        </h2>
                                        <div class="byline">
                                            <span>&nbsp;</span></a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>

@endsection