@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Document Profile - {{@$get_emp->eid.' - '.@$get_emp->empname}}</h3>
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
            <div class="row"  id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Add Data</h2>

                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <br />
                            <form action="{{ url('dashboard/profile/document-add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="eid" value="{{ request()->segment(4) }}">
                                <input type="hidden" name="empname" value="{{ session()->get('empname') }}">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name"> Document Type
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" required="required" tabindex="-2" name="jdoc" id="select_document">
                                            <option value="" selected="selected">-- Pilih --</option>
                                            <?php
                                            foreach ($get_type as $row_type) {
                                                echo '<option value="' . $row_type->comtabid . '" > 
                                                        ' . $row_type->comtab_nm . '
                                                    </option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Choose file
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="fupload" type="file" id="fupload" required="required" class="form-control col-md-7 col-xs-12" style="padding:0.2%;">
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <button type="submit" name="upload" value="upload" class="btn btn-success">Upload</button>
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
                            <th>No </th>
                            <th>Nama file </th>
                            <th>Document Type</th>
                            <th>Ukuran</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($get_all as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->name; ?></td>
                                <td><?php echo $row->doccat; ?></td>
                                <td><?php echo $row->size; ?></td>
                                <th>
                                    <a href="<?= asset($row->location) ?>" target="_blank" id="btn-edit" class="btn btn-sm btn-default" data-toggle="tooltip" data-placement="top" title="Lihat" onclick=""><i class="fa fa-search"></i> Lihat</a>
                                    <a href="<?= url('/dashboard/profile/delete-document/' . $row->eid) ?>" type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i> Hapus</a>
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