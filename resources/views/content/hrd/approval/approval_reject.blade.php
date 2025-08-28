@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Reject Approval</h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Approval <small>{{ $get_detail->reqid }}</small></h2>

                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form method="POST" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/approval/act-reject') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $get_detail->reqid }}">
                        <input type="hidden" name="userid" value="{{ session()->get('username') }}">
                        <input type="hidden" name="vempname" value="{{ session()->get('empname') }}">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> RequestID
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="requestid" name="requestid" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->reqid }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Date of Request
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="reqdt" name="reqdt" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->reqdt }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Employee ID
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="eid" name="eid" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->eid }}">

                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Name
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="empname" name="empname" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->empname }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Departement
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="deptnm" name="deptnm" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->deptnm }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Branch
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="branchnm" name="branchnm" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->branchnm }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Subject
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="mdesc" name="mdesc" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->mdesc }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Detail
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <textarea name="remarkuser" rows="5" readonly class="textbox" id="note_pad" style='width: 98%;'>{{ $get_detail->smemo }}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Remark
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <textarea name="solution" rows="5" class="textbox" id="note_pad" style='width: 98%;'></textarea>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a href="{{ url('/dashboard/approval') }}" class="btn btn-sm btn-default"><i class="fa fa-arrow-left"></i> Back</a>
                                <button type="submit" class="btn btn-sm btn-default">Reject</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection