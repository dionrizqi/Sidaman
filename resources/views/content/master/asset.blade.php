@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Master Asset</h3>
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
                            <form action="{{ url('/dashboard/asset/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <div class="row">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Item Name
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <select class="select2_single form-control" tabindex="-2" name="itemid" id="select_item">
                                                    <option value="" selected="selected">-- Pilih --</option>
                                                    <?php
                                                    foreach ($get_item as $row_item) {
                                                        echo '<option value="' . $row_item->itemid . '" > 
                                                        ' . $row_item->itemname . '
                                                    </option>';
                                                    }
                                                    ?>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Asset Description
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="assetdesc" type="text" id="assetdesc" required="required" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Register Date
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <div class="col-md-11 xdisplay_inputx form-group has-feedback">
                                                    <input type="text" class="form-control has-feedback-left" name="tglklaim" id="single_cal2" placeholder="Masukkan Tanggal" aria-describedby="inputSuccess2Status2">
                                                    <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                                                    <span id="inputSuccess2Status2" class="sr-only">(success)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Register No
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="assetregid" type="text" id="assetregid" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Serial No
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="serialno" type="text" id="serialno" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Item info 1
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="assetinfo1" type="text" id="assetinfo1" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Item info 2
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="assetinfo2" type="text" id="assetinfo2" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Item info 3
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="assetinfo3" type="text" id="assetinfo3" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>


                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Currency
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <select class="select2_single form-control" tabindex="-2" name="cur" id="select_curr">
                                                    <option value="" selected="selected">-- Pilih --</option>
                                                    <?php
                                                    foreach ($get_curr as $row_curr) {
                                                        echo '<option value="' . $row_curr->msid . '" > 
                                                        ' . $row_curr->msdesc . '
                                                    </option>';
                                                    }
                                                    ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Price
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="price" type="number" id="price" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Quantity
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="qty" type="number" id="qty" class="form-control col-md-7 col-xs-12">
                                            </div>

                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Location
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <select class="select2_single form-control" tabindex="-2" name="location" id="select_loc">
                                                    <option value="" selected="selected">-- Pilih --</option>
                                                    <?php
                                                    foreach ($get_loc as $row_loc) {
                                                        echo '<option value="' . $row_loc->msid . '" > 
                                                        ' . $row_loc->msdesc . '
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
                                                <select class="select2_single form-control" tabindex="-2" name="dept" id="selec_dept">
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
                                                <select class="select2_single form-control" tabindex="-2" name="eid" id="selec_emp">
                                                    <option value="" selected="selected">-- Pilih --</option>
                                                    <?php
                                                    foreach ($get_emp as $row_emp) {
                                                        echo '<option value="' . $row_emp->eid . '" > 
                                                        ' . $row_emp->empname . '
                                                    </option>';
                                                    }
                                                    ?>

                                                </select>
                                            </div>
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
                <table class="table datatables table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Code </th>
                            <th>Description</th>
                            <th>Category</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1; foreach($get_all as $row) {

                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->assetid; ?></td>
                                <td><?php echo $row->assetdesc; ?></td>
                                <td><?php echo $row->itemname; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" 
                                    onclick="passValue('<?=$row->assetid?>', '<?=$row->itemid?>', '<?=$row->assetdesc?>', '<?=$row->registerdt?>', '<?=$row->registerno?>', '<?=$row->serialno?>', '<?=$row->assetinfo1?>', '<?=$row->assetinfo2?>', '<?=$row->assetinfo3?>', '<?=$row->curr?>', '<?=$row->price?>', '<?=$row->qty?>', '<?=$row->location?>', '<?=$row->deptid?>', '<?=$row->eid?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="{{ url('/dashboard/asset/delete/'.$row->assetid) }}" class="btn btn-sm btn-default"><i class="fa fa-trash"></i> Delete</button>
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
    function passValue(assetid, itemid, assetdesc, registerdt, registerno, serialno, assetinfo1, assetinfo2, assetinfo3, curr, price, qty, location, deptid, eid) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#uniqid").val(assetid);
        $("#select_item").val(itemid).trigger('change');
        $("#assetdesc").val(assetdesc);
        $("#single_cal2").val(registerdt);
        $("#assetregid").val(registerno);
        $("#serialno").val(serialno);
        $("#assetinfo1").val(assetinfo1);
        $("#assetinfo2").val(assetinfo2);
        $("#assetinfo3").val(assetinfo3).trigger('change');
        $("#select_curr").val(curr).trigger('change');
        $("#price").val(price);
        $("#qty").val(qty);
        $("#select_loc").val(location).trigger('change');
        $("#selec_dept").val(deptid).trigger('change');
        $("#selec_emp").val(eid).trigger('change');
        $("#btn-submit").html('Edit');
    }
</script>
@endsection