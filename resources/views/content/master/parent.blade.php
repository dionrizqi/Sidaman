@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Master Parent</h3>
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
                            <h2>Tambah Data</h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <br />
                            <form action="{{ url('/dashboard/parent/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="userid" value=" {{ session()->get('username') }} ">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Division
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="div" id="select_div">
                                            <option value="" selected="selected">-- Pilih --</option>
                                            <?php
                                            foreach ($get_div as $row_div) {
                                                echo '<option value="' . $row_div->msid . '" > 
                                                        ' . $row_div->msdesc . '
                                                    </option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Departement
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="dept" id="select_dept">
                                            <option value="" selected="selected">-- Pilih --</option>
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee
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
                            <th>Division </th>
                            <th>Code </th>
                            <th>Dept Name</th>
                            <th>Dept Head</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($get_all as $row) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->divname; ?></td>
                                <td><?php echo $row->dept; ?></td>
                                <td><?php echo $row->deptname; ?></td>
                                <td><?php echo $row->empname; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" onclick="passValue('<?= $row->id ?>','<?= $row->div ?>','<?= $row->dept ?>','<?= $row->eid ?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="{{ url('/dashboard/parent/delete/'.$row->id) }}" class="btn btn-sm btn-default"><i class="fa fa-trash"></i> Delete</button>
                                </th>
                            <?php
                        }
                            ?>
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
    function passValue(id, div, dept, eid) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_div").val(div).trigger('change');
        $("#uniqid").val(id);
        $("#select_dept").val(dept).trigger('change');
        $("#select_emp").val(eid).trigger('change');
        $("#btn-submit").html('Edit');
    }
</script>
@endsection