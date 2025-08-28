@extends('template.main')

@section('content')
<?php
if (session()->get('level') == 'emp') {
    $url = 'user';
} else {
    $url = 'dashboard';
} ?>
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>IT Request - {{ request()->segment(4) }}</h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Update <small></small></h2>

                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/it-request/act-edit') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $get_detail->requestid }}">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> RequestID
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="requestid" name="requestid" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->requestid }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Date of Request
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="dor" name="dor" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->dor }}">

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
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Dept
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="dept" name="dept" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->dept }}">

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Branch
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="branch" name="branch" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_detail->branch }}">
                            </div>
                        </div>



                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Subject
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="subjectid" id="subjectid" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_subject_a as $row_subject_a) {
                                        if ($row_subject_a->subjectid == $get_detail->subjectid) {
                                            $selsubject_a = 'selected';
                                        } else {
                                            $selsubject_a = '';
                                        }
                                        echo '<option value="' . $row_subject_a->subjectid . '" '.$selsubject_a.'> 
                                                        ' . $row_subject_a->subjectnm . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Subject
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="subjectid" id="subjectid" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option><?php
                                    foreach ($get_subject_b as $row_subject_b) {
                                        if ($row_subject_b->msid == $get_detail->deptto) {
                                            $selsubject_b = 'selected';
                                        } else {
                                            $selsubject_b = '';
                                        }
                                        echo '<option value="' . $row_subject_b->msid . '" '.$selsubject_b.'> 
                                                        ' . $row_subject_b->msdesc . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Remark
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <textarea name="remarkuser" rows="7" class="textbox" id="note_pad" style='width: 98%;'>{{ $get_detail->remarkuser }}</textarea>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a href="{{ url('/'.$url.'/it-request') }}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</a>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection