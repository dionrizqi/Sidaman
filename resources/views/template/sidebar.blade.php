<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        <div class="navbar nav_title" style="border: 0;">
            <a href="#" class="site_title"><i class="fa fa-desktop"></i> <span>SIDAMAN 1.0 </span></a>
        </div>
        <div class="clearfix"></div>

        <!-- menu prile quick info -->
        <div class="profile">
            <div class="profile_pic">
                <img src="{{ url('asset/images/users.png') }}" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Selamat Datang,</span>
                <h2>{{ session()->get('username'); }}</h2>

            </div>
        </div>
        <!-- /menu prile quick info -->

        <br />

        <!-- sidebar menu -->
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <h3>Generals</h3>
                <ul class="nav side-menu">
                    <li><a href="{{ url('/dashboard') }}"><i class="fa fa-home"></i> Home </a></li>
                    <li><a href="{{ url('/dashboard/profile') }}"><i class='fa fa-user'></i> Profile</a></li>
                    @if (session()->get('level') == 'admin')
                    <li><a href="{{ url('/dashboard/employee') }}"><i class='fa fa-users'></i> Employee</a></li>
                    <li><a href="{{ url('/dashboard/presency') }}"><i class='fa fa-briefcase'></i> Presency</a></li>
                    <li><a href="{{ url('/dashboard/leave') }}"><i class='fa fa-briefcase'></i> Leave</a></li>
                    <li><a href="{{ url('/dashboard/tam') }}"><i class='fa fa-clock-o'></i> TAM</a></li>
                    <!-- <li><a href="{{ url('/dashboard/it-request') }}"><i class='fa fa-cube'></i> Request</a></li> -->
                    <li><a href="{{ url('/dashboard/approval') }}"><i class='fa fa-check-square'></i> Approval</a></li>
                    <li><a href="{{ url('/dashboard/report') }}"><i class='fa fa-cube'></i> Report</a></li>
                    <!-- <li><a href="{{ url('/dashboard/payroll') }}"><i class='fa fa-briefcase'></i> Payroll Management</a></li>
                    <li><a href="{{ url('/dashboard/payroll-trans') }}"><i class='fa fa-money'></i> Payroll Transaction</a></li> -->
                    <li><a><i class='fa fa-wrench'></i> Setup<span class='fa fa-chevron-down'></span></a>
                        <ul class='nav child_menu'>
                            <li><a href="{{ url('/dashboard/master') }}"><i class='fa fa-wrench'></i> Master</a></li>
                            <li><a href="{{ url('/dashboard/parent') }}"><i class='fa fa-cube'></i> Parent</a></li>
                            <!-- <li><a href="{{ url('/dashboard/item') }}"><i class='fa fa-cube'></i> Item</a></li> -->
                            <!-- <li><a href="{{ url('/dashboard/asset') }}"><i class='fa fa-cube'></i> Asset</a></li> -->
                            <li><a href="{{ url('/dashboard/company') }}"><i class='fa fa-suitcase'></i> Company</a></li>
                            <!-- <li><a href="{{ url('/dashboard/holiday') }}"><i class='fa fa-suitcase'></i> Holiday</a></li> -->
                            <!-- <li><a href="{{ url('/dashboard/import') }}"><i class='fa fa-suitcase'></i> Import</a></li> -->
                            <!-- <li><a href="{{ url('/dashboard/notif') }}"><i class='fa fa-suitcase'></i> Notif</a></li> -->
                        </ul>
                        @elseif (session()->get('level') == 'sga')
                    <li><a href="{{ url('/dashboard/item') }}"><i class='fa fa-cube'></i> Item</a></li>
                    <li><a href="{{ url('/dashboard/asset') }}"><i class='fa fa-cube'></i> Asset</a></li>
                    <li><a href="{{ url('/dashboard/company') }}"><i class='fa fa-suitcase'></i> Company</a></li>
                    <!-- <li><a href="{{ url('/dashboard/it-request') }}"><i class='fa fa-cube'></i> Request</a></li> -->
                    <li><a href="{{ url('/dashboard/approval') }}"><i class='fa fa-check-square'></i> Approval</a></li>
                    @elseif (session()->get('level') == 'shr')
                    <li><a href="{{ url('/dashboard/employee') }}"><i class='fa fa-users'></i> Employee</a></li>
                    <li><a href="{{ url('/dashboard/presency') }}"><i class='fa fa-briefcase'></i> Presency</a></li>
                    <li><a href="{{ url('/dashboard/leave') }}"><i class='fa fa-briefcase'></i> Leave</a></li>
                    <li><a href="{{ url('/dashboard/approval') }}"><i class='fa fa-check-square'></i> Approval</a></li>
                    <li><a href="{{ url('/dashboard/tam') }}"><i class='fa fa-clock-o'></i> TAM</a></li>
                    <!-- <li><a href="{{ url('/dashboard/payroll') }}"><i class='fa fa-briefcase'></i> Payroll Management</a></li>
                    <li><a href="{{ url('/dashboard/payroll-trans') }}"><i class='fa fa-money'></i> Payroll Transaction</a></li> -->
                    <li><a href="{{ url('/dashboard/master') }}"><i class='fa fa-wrench'></i> Master</a></li>
                    <li><a href="{{ url('/dashboard/parent') }}"><i class='fa fa-cube'></i> Parent</a></li>
                    <li><a href="{{ url('/dashboard/report') }}"><i class='fa fa-cube'></i> Report</a></li>
                    <!-- <li><a href='#'><i class='fa fa-download'></i> Download</a></li> -->
                    @else
                    @endif
                    <!-- <li><a href="media.php?module=report"><i class="fa fa-table"></i> Report </a></li> -->
                </ul>
            </div>
        </div>
        <!-- /sidebar menu -->
    </div>
</div>