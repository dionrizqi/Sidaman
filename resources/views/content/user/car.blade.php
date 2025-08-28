@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>CAR POOL</h3>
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
                            <form action="{{ url('/user/car/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="eid" value="<?php echo session()->get('eid'); ?>">
                                <input type="hidden" name="empname" value="<?php echo session()->get('empname'); ?>">
                                <input type="hidden" name="userid" value="<?php echo session()->get('username'); ?>">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Destination
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="destination" name="destination" class="form-control col-md-7 col-xs-12" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="startdt" name="startdt" class="form-control col-md-7 col-xs-12" value="">
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">End
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="enddt" name="enddt" class="form-control col-md-7 col-xs-12" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Reason
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea name="reason" rows="3" class="textbox" id="note_pad1" style='width: 98%;'></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Remarks
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea name="remarkuser" rows="5" class="textbox" id="note_pad2" style='width: 98%;'></textarea>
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
                <table class="table datatables table-bordered">
                    <thead>
                        <tr>
                            <th>ID </th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Destination</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($get_all  as $row) {

                        ?>
                            <tr>
                                <td><?php echo $row->requestid; ?></td>
                                <td><?php echo $row->subjectnm; ?></td>
                                <td><?php echo $row->startdt; ?></td>
                                <td><?php echo $row->ufield1; ?></td>
                                <td><?php echo $row->statreq; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default"
                                        onclick="passValue('<?= $row->requestid ?>', '<?= $row->ufield1 ?>', '<?= $row->startdt ?>', '<?= $row->enddt ?>', 
                                        '<?= $row->reason ?>', '<?= $row->remarkuser ?>')">
                                        <i class="fa fa-search"></i> Edit
                                    </button>
                                    <a href="{{ url('/user/car/delete/'.$row->requestid) }}" class="btn btn-sm btn-default"><i class="fa fa-trash"></i> Delete</button>
                                </th>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    function passValue(requestid, ufield1, startdt, enddt, reason, remarkuser) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#uniqid").val(requestid);
        $("#destination").val(ufield1);
        $("#startdt").val(startdt.substring(0,11));
        $("#enddt").val(enddt.substring(0,11));
        $("#note_pad1").val(reason);
        $("#note_pad2").val(remarkuser);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection