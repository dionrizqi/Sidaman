@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title" >
        <div class="title_left">
            <h3>Profile Contact</h3>
            <h3> {{ session()->get('eid') . ' - ' . session()->get('empname') }}</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Add Data</button>
                <a href="{{ url('/dashboard/profile') }} " class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>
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
                            <form action="{{ url('/dashboard/profile/add-contact') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="eid" value="{{ session()->get('eid') }}">
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Address
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input required name="address" type="text" id="address" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">City
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select required class="select2_single form-control" tabindex="-2" name="city" id="select_contact">
                                            <option value="" selected="selected">-- Pilih --</option>
                                            <?php
                                            foreach ($get_city as $row_city) {
                                                echo '<option value="' . $row_city->comtabid . '"> 
                                                        ' . $row_city->comtab_nm . '
                                                    </option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Phone
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="phone" type="text" id="phone" class="form-control col-md-7 col-xs-12">
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Handphone
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input required name="mobile" type="text" id="mobile" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="ln_solid"></div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                        <button type="submit" class="btn btn-success" id="btn-submit">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div id="hasil"></div>
            <div>
                <table class="table datatables table-bordered" id="tbl_contact_prf">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Address </th>
                            <th>City </th>
                            <th>Phone </th>
                            <th>Handphone </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1;foreach ($get_all as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->address; ?></td>
                                <td><?php echo $row->city; ?></td>
                                <td><?php echo $row->phone; ?></td>
                                <td><?php echo $row->mobile; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" data-toggle="tooltip" id="btn-edit" data-placement="top" title="Edit" onclick="passValue('<?=$row->id?>', '<?=$row->address?>', '<?=$row->city?>','<?=$row->phone?>','<?=$row->mobile?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="<?=url('/dashboard/profile/delete-contact/'.$row->id)?>" type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" ><i class="fa fa-trash"></i> Hapus</a>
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
    function passValue(id, address, city, phone, mobile){
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#select_contact").val(city).trigger('change');
        $("#address").val(address);
        $("#phone").val(phone);
        $("#mobile").val(mobile);
        $("#uniqid").val(id);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection