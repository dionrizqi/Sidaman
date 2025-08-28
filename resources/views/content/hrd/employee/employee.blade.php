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
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <!-- <input type="text" required="required" class="form-control" placeholder="Search" id="txtcari"> -->
                <!-- <br> -->
            </div>
            <div class="row" id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Tambah Data</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <br />
                            <form action="{{ url('dashboard/employee/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee ID
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="nik" type="text" id="first-name" required="required" class="form-control col-md-7 col-xs-12">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Name
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="empname" type="text" id="empname" required="required" class="form-control col-md-7 col-xs-12">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Date Of Birth
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                                    <input type="date" class="form-control has-feedback-left" name="dob" id="" placeholder="Masukkan Tanggal" required="required" aria-describedby="inputSuccess2Status2">
                                                    <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                                    <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Place
                                                of Birth
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="pob" type="text" id="pob" class="form-control col-md-7 col-xs-12">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Sex
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-5">
                                                <select class="select2_single form-control" tabindex="-2" name="sex" id="select_sex">
                                                    <option disabled selected>Pilih</option>
                                                    <?php
                                                    foreach ($get_jk as $row_jk) {
                                                        echo '<option value="' . $row_jk->msid . '" > 
                                                        ' . $row_jk->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Religion
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-5">
                                                <select class="select2_single form-control" tabindex="-2" name="religion" id="select_religion">
                                                    <option disabled selected>Pilih</option>
                                                    <?php
                                                    foreach ($get_rel as $row_rel) {
                                                        echo '<option value="' . $row_rel->msid . '" > 
                                                        ' . $row_rel->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Marital
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-5">
                                                <select class="select2_single form-control" tabindex="-2" name="marstat" id="select_marital">
                                                    <option disabled selected>Pilih</option>
                                                    <?php
                                                    foreach ($get_sk as $row_sk) {
                                                        echo '<option value="' . $row_sk->msid . '" > 
                                                        ' . $row_sk->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee Status
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-5">
                                                <select class="select2_single form-control" tabindex="-2" name="empstat" id="select_status">
                                                    <option disabled selected>Pilih</option>
                                                    <?php
                                                    foreach ($get_st as $row_st) {
                                                        echo '<option value="' . $row_st->msid . '" > 
                                                        ' . $row_st->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Job
                                                Title
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="title" type="text" id="title" required="required" class="form-control col-md-7 col-xs-12">
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Branch
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-5">
                                                <select class="select2_single form-control" tabindex="-2" name="branch" id="select_branch">
                                                    <option disabled selected>Pilih</option>
                                                    <?php
                                                    foreach ($get_br as $row_br) {
                                                        echo '<option value="' . $row_br->msid . '" > 
                                                        ' . $row_br->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Dept
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-5">
                                                <select class="select2_single form-control" tabindex="-2" name="dept" id="select_dept">
                                                    <option disabled selected>Pilih</option>
                                                    <?php
                                                    foreach ($get_dept as $row_dept) {
                                                        echo '<option value="' . $row_dept->msid . '" > 
                                                        ' . $row_dept->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Email
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="email" name="email" class="form-control col-md-7 col-xs-12" value="{{ session()->get('email') }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Join
                                                Date
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                                    <input type="date" class="form-control has-feedback-left" name="joindt" id="" placeholder="Masukkan Tanggal" required="required" aria-describedby="inputSuccess2Status2">
                                                    <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                                    <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                                </div>
                                            </div>
                                        </div>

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
            <div id="hasil"></div>
            <div id="tabel_awal">
                <table class="table table-bordered" id="tbl_employee">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>EID</th>
                            <th>Name</th>
                            <th>Branch</th>
                            <th>Dept</th>
                            <th>Title</th>
                            <th></th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#tbl_employee').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": "{{ route('dashboard.employee.data') }}",
            "columns": [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                }, {
                    "data": "eid"
                },
                {
                    "data": "empname"
                },
                {
                    "data": "branch"
                },
                {
                    "data": "dept"
                },
                {
                    "data": "title"
                },
                {
                    "data": "action",
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
    });
</script>
@endsection