@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Master Employee</h3>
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
                    <form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/employee/act-resign') }}">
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
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Name
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="empname" name="empname" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->empname}}">
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Date of Birth
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="date" id="dob" name="dob" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->dob}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Place of
                                Birth
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="pob" name="pob" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->pob}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Sex
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="sex" id="sex" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->sex}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Title
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="title" name="title" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->title}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Join Date
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="date" id="joindt" name="joindt" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->joindt}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Marital
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="marstat" id="marstat" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->marstat}}</option>
                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Religion
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="religion" id="religion" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->religion}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Address
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="address" name="address" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->address}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Departement
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="dept" id="dept" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->dept}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Branch
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="branch" id="branch" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->branch}}</option>
                                </select>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee
                                Status
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="empstat" id="empstat" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->empstat}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Grade
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="number" id="grade" name="grade" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->grade}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Email
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="email" name="email" readonly class="form-control col-md-7 col-xs-12" value="{{$get_emp->email}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Parent ID
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select disabled class="select2_single form-control" tabindex="-2" name="parentid" id="parentid" onChange="display(this.value)">
                                    <option value="" selected="selected">{{$get_emp->parentid}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Resign Date
                            </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="date" id="resigndt" name="resigndt" required="required" class="form-control col-md-7 col-xs-12" value="{{$get_emp->resigndt}}">
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a href="{{ url('/dashboard/employee') }}" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="back" ><i class="fa fa-arrow-left"></i> Back</a>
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