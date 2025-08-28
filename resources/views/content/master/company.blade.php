@extends('template.main')

@section('content')

<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Master Company</h3>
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
                            <form action="{{ url('/dashboard/company/add') }}" method="post" data-parsley-validate class="form-horizontal form-label-left">
                                @csrf
                                <input type="hidden" name="uniqid" id="uniqid" value="">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Company Name
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="comp_name" type="text" id="comp_name" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Address
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="address" type="text" id="address" required="required" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">City
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select class="select2_single form-control" tabindex="-2" name="city" id="select_city">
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Phone
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="phone" type="text" id="phone" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Fax
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="fax" type="text" id="fax" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Email
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="email" type="text" id="email" class="form-control col-md-7 col-xs-12">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">PIC
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input name="pic" type="text" id="pic" class="form-control col-md-7 col-xs-12">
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
                            <th>ID </th>
                            <th>Company</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>PIC</th>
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
                                <td><?php echo $row->companyid; ?></td>
                                <td><?php echo $row->comp_name; ?></td>
                                <td><?php echo $row->address; ?></td>
                                <td><?php echo $row->phone; ?></td>
                                <td><?php echo $row->pic; ?></td>
                                <th>
                                    <button type="button" class="btn btn-sm btn-default" 
                                    onclick="passValue('<?=$row->companyid?>', '<?=$row->comp_name?>', '<?=$row->address?>', '<?=$row->city?>', '<?=$row->phone?>', '<?=$row->fax?>', '<?=$row->email?>', '<?=$row->pic?>')"><i class="fa fa-search"></i> Edit</button>
                                    <a href="{{ url('/dashboard/company/delete/'.$row->companyid) }}" class="btn btn-sm btn-default"><i class="fa fa-trash"></i> Delete</button>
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
    function passValue(companyid, comp_name, address, city, phone, fax, email, pic) {
        if ($("#form_add").css('display') == 'none') {
            $("#form_add").fadeToggle(1000);
        }
        $("#uniqid").val(companyid);
        $("#select_city").val(city).trigger('change');
        $("#comp_name").val(comp_name);
        $("#address").val(address);
        $("#phone").val(phone);
        $("#fax").val(fax);
        $("#email").val(email);
        $("#pic").val(pic);
        $("#btn-submit").html('Edit');
    }
</script>
@endsection