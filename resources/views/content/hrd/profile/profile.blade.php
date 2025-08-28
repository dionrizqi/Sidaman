@extends('template.main')

@section('content')

<?php
if (session()->get('level') == 'emp') {
    $url = 'user';
    $btn_emp = '<a href="'.url('user/employee/pid/'.session()->get('eid')).'" class="btn btn-info btn-md"><i class="fa fa-user-md"></i> PID</a>';
    // $btn_emp .= '<a href="'.url('user/employee/slip/'.session()->get('eid')).'" class="btn btn-info btn-md"><i class="fa fa-folder"></i> Slip</a>';
} else {
    $url = 'dashboard';
    $btn_emp = '';
} ?>
<div class="clearfix"></div>
<div class="row">
    <div class="x_content top_spasi">
        <div id="tabel_awal">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Profile </h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <br />
                            <form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/profile/update') }}">
                                @csrf
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Username
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="username" name="username" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ session()->get('username') }}">
                                    </div>
                                </div>

                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Emplooyee ID
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="eid" name="eid" readonly class="form-control col-md-7 col-xs-12" value="{{ session()->get('eid') }}">
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Name
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="empname" name="empname" class="form-control col-md-7 col-xs-12" value="{{ session()->get('empname') }}">
                                    </div>
                                </div>

                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Tempat Lahir
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="pob" name="pob" class="form-control col-md-7 col-xs-12" id value="{{ session()->get('pob') }}">
                                    </div>
                                </div>

                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Tanggal Lahir
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="dob" name="dob" class="form-control col-md-7 col-xs-12" value="{{ session()->get('dob') }}">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Jenis Kelamin
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="jk" id="sex" onChange="(this.value)">
                                            <option value="" selected="selected">-- Pilih Jenis kelamin --</option>
                                            <?php
                                            foreach ($get_jk as $row_jk) {
                                                if ($row_jk->comtabid == session()->get('sex')) {
                                                    $seljk = 'selected';
                                                } else {
                                                    $seljk = '';
                                                }
                                                echo '<option value="' . $row_jk->comtabid . '"  ' . $seljk . '> 
                                                        ' . $row_jk->comtab_nm . '
                                                    </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Status Perkawinan
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="sk" id="marstat" onChange="(this.value)">
                                            <option value="" selected="selected">-- Pilih Jenis kelamin --</option>
                                            <?php
                                            foreach ($get_sk as $row_sk) {
                                                if ($row_sk->comtabid == session()->get('sex')) {
                                                    $selsk = 'selected';
                                                } else {
                                                    $selsk = '';
                                                }
                                                echo '<option value="' . $row_sk->comtabid . '"  ' . $selsk . '> 
                                                        ' . $row_sk->comtab_nm . '
                                                    </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Title
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="title" name="title" required="required" readonly class="form-control col-md-7 col-xs-12" value="{{ session()->get('titleid') }}">
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level Title
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="ttitledesc" name="ttitledesc" required="required" readonly class="form-control col-md-7 col-xs-12" value="{{ session()->get('titledesc') }}">
                                    </div>
                                </div>

                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Join Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="joindt" name="joindt" readonly class="form-control col-md-7 col-xs-12" value="{{ session()->get('joindt') }}">
                                    </div>
                                </div>

                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Email
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{{ session()->get('email') }}">
                                    </div>
                                </div>

                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <a href="{{ url('/'.$url) }}" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>
                                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Submit</button>
                                        <a href="{{ url('/'.$url.'/profile/contact') }}" class="btn btn-info btn-md"><i class="fa fa-envelope"></i> Contact</a>
                                        <a href="{{ url('/'.$url.'/profile/education/'.session()->get('eid')) }}" class="btn btn-info btn-md"><i class="fa fa-mortar-board"></i> Education</a>
                                        <a href="{{ url('/'.$url.'/profile/work') }}" class="btn btn-info btn-md"><i class="fa fa-user-md"></i> Experience</a>
                                        <a href="{{ url('/'.$url.'/profile/change-password') }}" class="btn btn-info btn-md"><i class="fa fa-key"></i> Password</a>
                                        <a href="{{ url('/'.$url.'/profile/document/'.session()->get('eid')) }}" class="btn btn-info btn-md"><i class="fa fa-folder"></i> Document</a>
                                        <?=$btn_emp?>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection