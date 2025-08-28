@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Profile Education</h3>
            <h3> {{@$get_emp->eid.' - '.@$get_emp->empname}}</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
                <a href="javascript:void(0)" onclick="window.history.back()" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</a>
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
                            <form action="{{ url('/dashboard/profile/education-add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="eid" value="{{ session()->get('eid') }}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Level
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="level" id="select_edu">
                                            <option value="" selected="selected">-- Pilih --</option>
                                            <?php
                                            foreach ($get_edu as $row_edu) {
                                                echo '<option value="' . $row_edu->comtabid . '" > 
                                                        ' . $row_edu->comtab_nm . '
                                                    </option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Institution
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="institution" type="text" id="institution" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Major
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="major" type="text" id="major" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Year
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="year" type="number" id="year" required="required" class="form-control col-md-7 col-xs-12">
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
                            <th>Level </th>
                            <th>Institution </th>
                            <th>Major </th>
                            <th>Year </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($get_all as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->level; ?></td>
                                <td><?php echo $row->institution; ?></td>
                                <td><?php echo $row->major; ?></td>
                                <td><?php echo $row->syear; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" id="btn-edit" data-toggle="tooltip" data-placement="top" title="Edit" onclick="passValue('<?= $row->id ?>', '<?= $row->level ?>', '<?= $row->institution ?>','<?= $row->syear ?>','<?= $row->major ?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="<?= url('/dashboard/profile/delete-education/' . $row->id) ?>" type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i> Hapus</a>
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
    function passValue(id, level, institution, year, major) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_edu").val(level).trigger('change');
        $("#institution").val(institution);
        $("#major").val(major);
        $("#year").val(year);
        $("#uniqid").val(id);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection