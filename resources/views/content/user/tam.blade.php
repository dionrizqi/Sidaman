@extends('template.main')

@section('content')

<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Time Attendance Management</h3>
            <h3>{{ session()->get('eid') .' - '. session()->get('empname') }}</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">

            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <!-- <input type="text" required="required" class="form-control" placeholder="Search" id="txtcari"> -->
                <input type="hidden" type="text" id="veid" name="veid" readonly class="form-control col-md-7 col-xs-12" value="{{ session()->get('eid') }}">
            </div>
            <div class="row" id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">

                </div>
            </div>
            <div id="hasil"></div>
            <div id="tabel_awal" class="table-responsive-lg">
                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="col-md-3 col-sm-3 col-xs-6"><span class="glyphicon glyphicon-user"></span>User&Tab;</div>
                                <div class="col-md-7 ">:<?php echo $get_tam->eid . '- ' . $get_tam->empname; ?></div><br>
                                <div class="col-md-3 col-sm-3 col-xs-6"><span class="glyphicon glyphicon-tag">Branch&Tab;</div>
                                <div class=" col-md-7 ">:<?php echo $get_tam->branch; ?></div><br>
                                <div class="col-md-3 col-sm-3 col-xs-6"><span class="glyphicon glyphicon-briefcase">Dept&Tab;</div>
                                <div class=" col-md-7 ">:<?php echo $get_tam->dept; ?></div><br>
                                <div class="col-md-3 col-sm-3 col-xs-6"><span class="glyphicon glyphicon-exclamation-sign">Title&Tab;</div>
                                <div class=" col-md-7 ">:<?php echo $get_tam->title; ?></div><br>
                                <hr>
                                <a href="{{ url('/user/tam/presency/'. session()->get('eid')) }}" class="btn btn-info"><i class="fa fa-search"></i> Presency</a>
                                <a href="{{ url('/user/tam/leave/'. session()->get('eid')) }}" class="btn btn-primary"><i class="fa fa-search"></i> Leave</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection