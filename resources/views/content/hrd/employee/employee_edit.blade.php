@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Master Employee - {{$get_emp->eid.' - '.$get_emp->empname}}</h3>
        </div>


    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Update <small>{{$get_emp->eid}}</small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/employee/act-edit') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{$get_emp->eid}}">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee ID
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="first-name" name="eid" required="required" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->eid}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">QRCODE
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <img src="http://api.plninsurance.co.id:8080/api.sidaman/emp?eid=<?= $get_emp->eid ?>" required="required" readonly class="  col-md-7 col-xs-12">
                            </div>

                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Name
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="empname" name="empname" required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->empname}}">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Date of Birth
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="date" id="dob" name="dob" required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->dob}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Place of
                                Birth
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="pob" name="pob" required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->pob}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Sex
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="sex" id="sex" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_jk as $row_jk) {
                                        if ($row_jk->msid == $get_emp->sex) {
                                            $seljk = 'selected';
                                        } else {
                                            $seljk = '';
                                        }
                                        echo '<option value="' . $row_jk->msid . '" '.$seljk.'> 
                                                        ' . $row_jk->msdesc . '
                                                    </option>';
                                    }
                                    ?>

                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Title
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="title" name="title" class="form-control col-md-7 col-xs-12" value="{{$get_emp->title}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Join Date
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="date" id="joindt" name="joindt" required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->joindt}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Marital
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="marstat" id="marstat" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_sk as $row_sk) {
                                        if ($row_sk->msid == $get_emp->marstat) {
                                            $selsk = 'selected';
                                        } else {
                                            $selsk = '';
                                        }
                                        echo '<option value="' . $row_sk->msid . '" '.$selsk.'> 
                                                        ' . $row_sk->msdesc . '
                                                    </option>';
                                    }
                                    ?>

                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Religion
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="religion" id="religion" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_rel as $row_rel) {
                                        if ($row_rel->msid == $get_emp->religion) {
                                            $selrel = 'selected';
                                        } else {
                                            $selrel = '';
                                        }
                                        echo '<option value="' . $row_rel->msid . '" '.$selrel.'> 
                                                        ' . $row_rel->msdesc . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Address
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="address" name="address" class="form-control col-md-7 col-xs-12" value="{{$get_emp->address}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Departement
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="dept" id="dept" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_dept as $row_dept) {
                                        if ($row_dept->msid == $get_emp->dept) {
                                            $seldept = 'selected';
                                        } else {
                                            $seldept = '';
                                        }
                                        echo '<option value="' . $row_dept->msid . '" '.$seldept.'> 
                                                        ' . $row_dept->msdesc . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Branch
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="branch" id="branch" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_br as $row_br) {
                                        if ($row_br->msid == $get_emp->branch) {
                                            $selbr = 'selected';
                                        } else {
                                            $selbr = '';
                                        }
                                        echo '<option value="' . $row_br->msid . '" '.$selbr.'> 
                                                        ' . $row_br->msdesc . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee
                                Status
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="empstat" id="empstat" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option>
                                    <?php
                                    foreach ($get_st as $row_st) {
                                        if ($row_st->msid == $get_emp->empstat) {
                                            $selst = 'selected';
                                        } else {
                                            $selst = '';
                                        }
                                        echo '<option value="' . $row_st->msid . '" '.$selst.'> 
                                                        ' . $row_st->msdesc . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Grade
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="number" id="grade" name="grade" class="form-control col-md-7 col-xs-12" value="{{$get_emp->grade}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Email
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="email" name="email" class="form-control col-md-7 col-xs-12" value="{{$get_emp->email}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Parent ID
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select class="select2_single form-control" tabindex="-2" name="parentid" id="parentid" onChange="(this.value)">
                                    <option value="" selected="selected">-- choose category --</option><?php
                                    foreach ($get_par as $row_par) {
                                        if ($row_par->comtabid == $get_emp->parentid) {
                                            $selpar = 'selected';
                                        } else {
                                            $selpar = '';
                                        }
                                        echo '<option value="' . $row_par->comtabid . '" '.$selpar.'> 
                                                        ' . $row_par->comtab_nm . '
                                                    </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a href="{{ url('/dashboard/employee') }}" class="btn btn-warning"><i class="fa fa-arrow-left"></i> Back</a>
                                <button type="submit" class="btn btn-success">Submit</button>
                                <a href="{{ url('dashboard/employee/pid/'.$get_emp->eid) }}" class="btn btn-info"><i class="fa fa-search"></i> PID</a>
                                <a href="{{ url('dashboard/profile/document/'.$get_emp->eid) }}" class="btn btn-info btn-md"><i class="fa fa-folder"></i> Document</a>
                                <a href="{{ url('dashboard/profile/education/'.$get_emp->eid) }}" class="btn btn-info"><i class="fa fa-search"></i> Education</a>
                                <a href="{{ url('dashboard/employee/dependent/'.$get_emp->eid) }}" class="btn btn-info"><i class="fa fa-search"></i> Dependent</a>
                                <a href="{{ url('dashboard/employee/promotion/'.$get_emp->eid) }}" class="btn btn-info"><i class="fa fa-search"></i> Promotion</a>
                                <a href="{{ url('dashboard/employee/mutation/'.$get_emp->eid) }}" class="btn btn-info"><i class="fa fa-search"></i> Mutation</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection