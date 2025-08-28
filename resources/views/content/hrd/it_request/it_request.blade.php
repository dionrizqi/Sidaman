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
            <h3>IT Request</h3>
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
                            <form action="{{ url('/dashboard/it-request/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="eid" value="{{ session()->get('eid') }}">
                                <input type="hidden" name="empname" value="{{ session()->get('empname') }}">
                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Request ID
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="uniqid" type="text" readonly id="uniqid" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Type
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="purctype" id="select_it">
                                            <option disabled selected>Pilih</option>
                                            <?php
                                            foreach ($get_it as $row_it) {
                                                echo '<option value="' . $row_it->msid . '"> 
                                                        ' . $row_it->msdesc . '
                                                    </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="date" id="startdt" name="startdt" class="form-control col-md-7 col-xs-12" value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Description
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea name="reason" rows="3" class="textbox" id="note_pad" style='width: 98%;'></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Remarks
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea name="remarkuser" rows="5" class="textbox" id="note_pad" style='width: 98%;'></textarea>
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
                            <th>Description</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($get_all as $row) {
                        ?>
                            <tr>
                                <td><?php echo $row->requestid; ?></td>
                                <td><?php echo $row->subjectnm; ?></td>
                                <td><?php echo $row->startdt; ?></td>
                                <td><?php echo $row->reason; ?></td>
                                <td><?php echo $row->statreq; ?></td>
                                <th>
                                    <a href="{{ url('/'.$url.'/it-request/edit/'.$row->requestid) }}" id="btn-edit" class="btn btn-primary"><i class="fa fa-search"></i> Edit</a>
                                    <a href="{{ url('/dashboard/it-request/delete/'.$row->requestid) }}" class="btn btn-danger"><i class="fa fa-trash"></i> Hapus</a>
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