<?php if (session()->get('level') == 'emp') { ?>
    <br>
    <nav class="navbar navbar-default navbar-static-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="glyphicon glyphicon-menu-hamburger"></span>
                </button>
                <a class="navbar-brand" href="index.php"><i class="fa fa-desktop"></i> <span>SIDAMAN 1.0 </span></a>
            </div>
            <div class="navbar-collapse collapse">
                <ul class="nav navbar-nav">
                    <li><a href="{{ url('/user/profile') }}"><i class='fa fa-user'></i> PROFILE</a></li>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class='fa fa-users'></i> HRD <span class="caret"></span></a>
                        <ul class="dropdown-menu child_menu">
                            <li><a href="{{ url('/user/presency') }}"><i class='fa fa-briefcase'></i> Presency</a></li>
                            <li><a href="{{ url('/user/leave') }}"><i class='fa fa-briefcase'></i> Leave</a></li>
                            <li><a href="{{ url('/user/tam') }}"><i class='fa fa-clock-o'></i> TAM</a></li>
                        </ul>
                    </li>
                    <!-- <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class='fa fa-pencil-square-o'></i> GA <span class="caret"></span></a>
                        <ul class="dropdown-menu child_menu">
                            <li><a href="{{ url('/user/sppd') }}"><i class='fa fa-plane'></i> SPPD</a></li>
                            <li><a href="{{ url('/user/car') }}"><i class='fa fa-car'></i> Car pool</a></li>
                            <li><a href="{{ url('/user/purchase') }}"><i class='fa fa-clock-o'></i> Purchasing</a></li>
                        </ul>
                    </li> -->
                    <!-- <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class='fa fa-laptop'></i> IT <span class="caret"></span></a>
                        <ul class="dropdown-menu child_menu">
                            <li><a href="{{ url('/user/it-request') }}"><i class='fa fa-briefcase'></i> Request</a></li>
                        </ul>
                    </li> -->
                    <li><a href="{{ url('/user/approval') }}"><i class='fa fa-check-square'></i> APPROVAL</a></li>
                    <!-- <li><a href="{{ url('/user/help') }}"><i class='fa fa-cube'></i> HELP</a></li> -->
                    <li><a href="{{ url('/user/comment') }}"><i class='fa fa fa-comments'></i> COMMENT</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">

                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class='fa fa-gear'></i> <?php echo session()->get('username') ?> <span class="caret"></span></a>
                        <ul class="dropdown-menu child_menu">
                            <?php
                            // if (in_array(session()->get('username'), ['YASKUR8001', 'NURMAN7410'])) :
                            //     echo "<li><a href='#'><i class='glyphicon glyphicon-credit-card'></i> ID_CARD</a></li>";
                            // endif;
                            ?>
                            <li><a href="{{ url('/user/report') }}"><i class="fa fa-flag"></i> Report</a></li>
                            <li><a href="{{ url('/logout') }}"><i class="fa fa-sign-out"></i> Logout</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
<?php } else { ?>
    <!-- top navigation -->
    <div class="top_nav">
        <div class="nav_menu">
            <nav class="" role="navigation">
                <div class="nav toggle">
                    <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                </div>
                <ul class="nav navbar-nav navbar-right">
                    <li class="">
                        <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                            <img src="{{ url('asset/images/users.png') }}" alt=""><b style="color:black;">{{ session()->get('username'); }}</b>
                            <span class=" fa fa-angle-down"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-usermenu animated fadeInDown pull-right">

                            <li><a href="{{ url('/logout') }}"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- /top navigation -->
<?php } ?>