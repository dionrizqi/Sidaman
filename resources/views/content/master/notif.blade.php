@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Notifikasi Broadcast</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <!-- <input type="text" required="required" class="form-control hidden" placeholder="Search" id="txtcari"> -->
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
                            <form action="{{ url('/dashboard/notif/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="text" name="userlogin" class="hidden" value="{{ session()->get('eid') }}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">User
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="eid" id="select_emp">
                                            <option value="" selected="selected">-- Pilih Karyawan --</option>
                                            <?php
                                            foreach ($get_emp as $row_emp) {
                                                echo '<option value="' . $row_emp->eid . '"> 
                                                        ' . $row_emp->empname . '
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
                                        <input type="text" id="subj" name="subj" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Detail
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <textarea rows="15" type="text" id="detl" name="detl" required="required" class="form-control col-md-7 col-xs-12"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Start Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-12 xdisplay_inputx form-group has-feedback">
                                            <input type="date" class="form-control has-feedback-left" name="startdate" id="single_cals1" placeholder="Masukkan Tanggal" required="required" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">End Date
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-12 xdisplay_inputx form-group has-feedback">
                                            <input type="date" class="form-control has-feedback-left" name="enddate" id="single_cals2" placeholder="Masukkan Tanggal" required="required" aria-describedby="inputSuccess2Status2">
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
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Notif ID</th>
                            <th>User Recived</th>
                            <th>Subject</th>
                            <th>Detail</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($get_all as $row) {
                        ?>
                            <tr>
                                <td><?php echo $row->notifid; ?></td>
                                <td><?php echo $row->empname; ?></td>
                                <td><?php echo $row->subject; ?></td>
                                <td><?php echo $row->detail; ?></td>
                                <td><?php echo $row->status; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default"
                                        onclick="passValue('<?= $row->notifid ?>', '<?= $row->eid ?>', '<?= $row->subject ?>', '<?= $row->detail ?>', '<?= $row->startdt ?>', '<?= $row->enddt ?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="{{ url('/dashboard/notif/delete/'.$row->notifid) }}" class="btn btn-sm btn-default"><i class="fa fa-trash"></i> Delete</button>
                                </th>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    function passValue(notifid, eid, subject, detail, startdt, enddt) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_emp").val(eid).trigger('change');
        $("#uniqid").val(notifid);
        $("#subj").val(subject);
        $("#detl").val(detail);
        $("#single_cals1").val(startdt);
        $("#single_cals2").val(enddt);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection