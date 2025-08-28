@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Leave Transaction</h3>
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
            </div>
            <div class="row" id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Input Data</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <br />
                            <form action="{{ url('/dashboard/leave/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="userid" value="{{ session()->get('username') }}">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Presency ID
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="uniqid" type="text" readonly id="uniqid" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <?php if (session()->get('level') <> 'emp') { ?>
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee
                                        </label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <select class="select2_single form-control" tabindex="-2" name="eid" id="select_emp">
                                                <option disabled selected>Pilih</option>
                                                <?php
                                                foreach ($get_emp_sel as $row_emp_sel) {
                                                    echo '<option value="' . $row_emp_sel->eid . '"> 
                                                        ' . $row_emp_sel->empname . '
                                                    </option>';
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" name="streq" value="3">
                                <?php } else { ?>
                                    <input type="hidden" name="streq" value="1">
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Employee ID
                                        </label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <input type="text" id="eid" name="eid" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ session()->get('eid') }}">
                                        </div>
                                    </div>
                                <?php  } ?>


                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Type
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="ltype" id="select_pres">
                                            <option disabled selected>Pilih</option>
                                            <?php
                                            foreach ($get_pres as $row_pres) {
                                                echo '<option value="' . $row_pres->msid . '"> 
                                                        ' . $row_pres->msdesc . '
                                                    </option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Start
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="startdt" id="single_cal1" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">End Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="enddt" id="single_cal2" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Duration
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="duration" type="number" id="duration" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Reason
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="reason" type="text" id="reason" class="form-control col-md-7 col-xs-12">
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
                <table class="table table-bordered" id="tbl_presency">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Presency Id </th>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Reason</th>
                            <th>Status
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
        $('#tbl_presency').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": {
                url: "{{ route('dashboard.presency.data') }}",
                data:{ etype: "leave",
                    eid: '<?=session()->get('eid') ?? 0 ?> '
                }
            },
            "columns": [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                }, {
                    "data": "leaveid"
                },
                {
                    "data": "eid"
                },
                {
                    "data": "empname"
                },
                {
                    "data": "leavetype"
                },
                {
                    "data": "startdt",
                    "render": 
                    function( data, type, row, meta ) {
                        var adt = row.startdt.split(' ')[0];
                        var edt = row.enddt.split(' ')[0];
                        return adt + ' s/d ' + edt;                      
                    }
                },
                {
                    "data": "reason"
                },
                {
                    "data": "msdesc"
                },
                {
                    "data": "action",
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
    });
    
    function passValue(leaveid,eid, leavetype, startdt, enddt,duration, reason){
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_pres").val(leavetype).trigger('change');
        $("#select_emp").val(eid).trigger('change');
        $("#uniqid").val(leaveid);
        $("#single_cal1").val(startdt);
        $("#single_cal2").val(enddt);
        $("#reason").val(reason);
        $("#duration").val(duration);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection