@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Employee Mutation</h3>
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
                            <form action="{{ url('/dashboard/employee/mutation-add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="ptype" value="MUTATION">
                                <input type="hidden" name="eid" value="{{ $get_emp->eid }}">
                                <input type="hidden" name="prevcd" value="{{ $get_emp->dept }}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Current Dept
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="currdept" name="currdept" readonly required="required" class="form-control col-md-7 col-xs-12" value="{{ $get_emp->msdesc }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">New Dept
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="nextcd" id="select_dept">
                                            <option disabled selected>Pilih</option>
                                            <?php
                                            foreach ($get_dept as $row_dept) {
                                                echo '<option value="' . $row_dept->msid . '"> 
                                                        ' . $row_dept->msdesc . '
                                                    </option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Effective
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="col-md-12 xdisplay_inputx form-group has-feedback">
                                            <input type="text" class="form-control has-feedback-left" name="effective" id="single_cal1" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                            <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                            <span id="inputSuccess2Status2" class="sr-only">(success)</span>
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
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Type </th>
                            <th>Previous</th>
                            <th>Next</th>
                            <th>Effective</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($get_all as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->ptype; ?></td>
                                <td><?php echo $row->previous; ?></td>
                                <td><?php echo $row->next; ?></td>
                                <td><?php echo $row->effective; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" data-toggle="tooltip" data-placement="top" id="btn-edit" title="Edit" onclick="passValue('<?= $row->id ?>', '<?= $row->ptype ?>', '<?= $row->previous ?>','<?= $row->next ?>','<?= $row->effective ?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="<?= url('/dashboard/employee/mutation-delete/' . $row->id) ?>" type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i> Hapus</a>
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
    function passValue(id, ptype, previous, next, effective){
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_dept").val(next).trigger('change');
        $("#single_cal1").val(effective);
        $("#prevcd").val(previous);
        $("#uniqid").val(id);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection