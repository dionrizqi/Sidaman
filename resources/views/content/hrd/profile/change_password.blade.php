@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Change Password</h3>
        </div>


    </div>
    <div class="clearfix"></div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <!-- <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button> -->
        <a href="{{ url('/dashboard/profile') }}" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>
    </div>


    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Change Password <small>{{ session()->get('username') }}</small></h2>

                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/profile/act-change-password') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ session()->get('username') }}">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Username
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="username" name="username" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ session()->get('username') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="middle-name" class="control-label col-md-3 col-sm-3 col-xs-12">Password <span class="required">*</span> </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input id="pass" class="form-control col-md-7 col-xs-12" type="password" name="pass" value="">
                            </div>
                        </div>


                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <button type="submit" class="btn btn-success">Submit</button>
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