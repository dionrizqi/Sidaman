@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Profile Experience</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
                <a href="{{ url('/dashboard/profile') }}" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>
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
                            <form action="{{ url('/dashboard/profile/work-add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="eid" value="{{ session()->get('eid') }}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Company
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="institution" type="text" id="institution" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Dept
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="dept" type="text" id="dept" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Title
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="title" type="text" id="title" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Periode#1
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="yrstart" type="number" id="yrstart" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Periode#2
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="yrend" type="number" id="yrend" required="required" class="form-control col-md-7 col-xs-12">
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
                <table class="table datatables table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Company </th>
                            <th>Dept </th>
                            <th>Title </th>
                            <th>Start </th>
                            <th>End </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody><?php $no = 1;
                        foreach ($get_all as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->institution; ?></td>
                                <td><?php echo $row->dept; ?></td>
                                <td><?php echo $row->title; ?></td>
                                <td><?php echo $row->yrstart; ?></td>
                                <td><?php echo $row->yrend; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" id="btn-edit" data-toggle="tooltip" data-placement="top" title="Edit" 
                                    onclick="passValue('<?=$row->id?>', '<?=$row->dept?>', '<?=$row->institution?>','<?=$row->title?>','<?=$row->yrstart?>','<?=$row->yrend?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="<?= url('/dashboard/profile/delete-work/' . $row->id) ?>" type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i> Hapus</a>
                                </th>
                            </tr>
                        <?php } ?>
                       
                    </tbody>
                </table>
            </div>
            <?php


            ?>
        </div>
    </div>
</div>
</div>
</div>
@endsection

@section('script')
<script>
    function passValue(id, dept, institution, title, yrstart, yrend){
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#institution").val(institution);
        $("#title").val(title);
        $("#dept").val(dept);
        $("#yrstart").val(yrstart);
        $("#yrend").val(yrend);
        $("#uniqid").val(id);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection