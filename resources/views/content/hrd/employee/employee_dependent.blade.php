@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Dependent</h3>
            <h3>{{@$get_emp->eid.' - '.@$get_emp->empname}}</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
                <a href="{{ url('/dashboard/employee/edit/'.$get_emp->eid) }}" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <!-- <input type="text" required="required" class="form-control" placeholder="Search" id="txtcari"> -->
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
                            <form action="{{ url('/dashboard/employee/dependent-add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="id" value="{{ $get_emp->eid }}">
                                <input type="hidden" name="eid" value="{{ $get_emp->eid }}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Relation
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="relation" id="select_rel">
                                            <option disabled selected>Pilih</option>
                                            <?php
                                            foreach ($get_rel as $row_rel) {
                                                echo '<option value="' . $row_rel->msid . '"> 
                                                        ' . $row_rel->msdesc . '
                                                    </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Name
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="depname" type="text" id="depname" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Date of Birth
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="dob" id="single_cal1" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Sex
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-5">
                                        <select class="select2_single form-control" tabindex="-2" name="sex" id="select_jk">
                                            <option disabled selected>Pilih</option>
                                            <?php
                                            foreach ($get_jk as $row_jk) {
                                                echo '<option value="' . $row_jk->msid . '"> 
                                                        ' . $row_jk->msdesc . '
                                                    </option>';
                                            }
                                            ?>
                                        </select>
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
                            <th>No</th>
                            <th>Relation </th>
                            <th>Name</th>
                            <th>DOB</th>
                            <th>Sex</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($get_all as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->relation; ?></td>
                                <td><?php echo $row->depname; ?></td>
                                <td><?php echo $row->dob; ?></td>
                                <td><?php echo $row->sex; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" data-toggle="tooltip" data-placement="top" id="btn-edit" title="Edit" onclick="passValue('<?= $row->id ?>', '<?= $row->relation ?>', '<?= $row->depname ?>','<?= $row->dob ?>','<?= $row->sex ?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="<?= url('/dashboard/employee/dependent-delete/' . $row->id) ?>" type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i> Hapus</a>
                                </th>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</div>
@endsection


@section('script')

<script>
    function passValue(id, relation, depname, dob, sex){
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_rel").val(relation).trigger('change');
        $("#depname").val(depname);
        $("#single_cal1").val(dob);
        $("#select_jk").val(sex).trigger('change');
        $("#uniqid").val(id);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection