@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Master Data</h3>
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
                            <form action="{{ url('/dashboard/master/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Code
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="msid" type="text" id="msid" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">

                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Description
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="msdesc" type="text" id="msdesc" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Category
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="mstype" id="select_cat">
                                            <option value="" selected="selected">-- Pilih --</option>
                                            <?php
                                            foreach ($get_type as $row_type) {
                                                echo '<option value="' . $row_type->mstype . '" > 
                                                        ' . $row_type->mstype . '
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
                            <th>Code </th>
                            <th>Description</th>
                            <th>Category</th>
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
                                <td><?php echo $row->msid; ?></td>
                                <td><?php echo $row->msdesc; ?></td>
                                <td><?php echo $row->mstype; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" onclick="passValue('<?= $row->msid ?>','<?= $row->msdesc ?>','<?= $row->mstype ?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="{{ url('/dashboard/master/delete/'.$row->msid) }}" class="btn btn-sm btn-default"><i class="fa fa-trash"></i> Delete</button>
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
    function passValue(msid, msdesc, mstype) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_cat").val(mstype).trigger('change');
        $("#msid").val(msid);
        $("#msdesc").val(msdesc);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection