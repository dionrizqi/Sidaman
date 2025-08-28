@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Employee Personal ID</h3>
            <h3>{{@$get_emp->eid.' - '.@$get_emp->empname}}</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
                <?php
                if (session()->get('level') == 'emp') {
                    echo '<a href="' . url('/user/profile') . '" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>';
                } else {
                    echo '<a href="' . url('/dashboard/employee/edit/' . @$get_emp->eid) . '" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>';
                } ?>

            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">

            </div>
            <div class="row" id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Add Data</h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <br />
                            <form action="{{ url('/dashboard/employee/pid-add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="eid" value="{{@$get_emp->eid}}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee ID
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="tid" name="tid" class="form-control col-md-7 col-xs-12" readonly value="{{@$get_emp->eid}}">

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee Name
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="empname" name="empname" class="form-control col-md-7 col-xs-12" readonly value="{{@$get_emp->empname}}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Type
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="idtype" id="select_type">
                                            <?php
                                            foreach ($get_pid as $row_pid) {
                                                echo '<option value="' . $row_pid->msid . '"> 
                                                        ' . $row_pid->msdesc . '
                                                    </option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">ID Number
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="idno" type="text" id="idno" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Issued Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="issuedt" id="single_cal1" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Expired Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="expireddt" id="single_cal2" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <button type="submit" id="btn-submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div id="hasil"></div>
            <div id="tabel_awal">
                <table class="table table-bordered" id="tbl_employee_pid">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Type </th>
                            <th>Card No</th>
                            <th>Issue Date</th>
                            <th>Expired Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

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
        $('#tbl_employee_pid').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": {
                url: "{{ route('dashboard.employee.pid.data') }}",
                data: {
                    eid: '<?= @$get_emp->eid ?>'
                }
            },
            "columns": [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                }, {
                    "data": "idtype"
                },
                {
                    "data": "idno"
                },
                {
                    "data": "issuedt"
                },
                {
                    "data": "expireddt"
                },
                {
                    "data": "action",
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
    });

    function passValue(idno, idtype, issuedt, expireddt, id) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_type").val(idtype).trigger('change');
        $("#idno").val(idno);
        $("#single_cal1").val(issuedt);
        $("#single_cal2").val(expireddt);
        $("#uniqid").val(id);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection