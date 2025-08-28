@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="clearfix"></div>
    <div class="row">
        <div class="x_content">
            <div id="tabel_awal">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Report</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <br />
                                <form method="post" target="parent" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ url('/dashboard/report/print') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Report Type
                                        </label>
                                        <div class="col-md-6 col-sm-6 col-xs-12">
                                            <select required class="select2_single form-control" tabindex="-2" name="reptype" id="reptype" onChange="(this.value)">
                                                <option value="" selected="selected">-- Pilih Jenis Laporan --</option>
                                                <?php
                                                foreach ($get_rep as $row_rep) {
                                                    echo '<option value="' . $row_rep->repid . '"> 
                                                        ' . $row_rep->repname . '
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
                                            <select required class="select2_single form-control" tabindex="-2" name="dept" id="dept" onChange="(this.value)">
                                                <option value="" selected="selected">-- Pilih departement --</option>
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

                                    <?php if (session()->get('level') == 'emp') { ?>
                                            <input type="hidden" value="{{ session()->get('eid') }}" name="eid" id="eid">
                                    <?php } else { ?>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Employee
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <select class="select2_single form-control" tabindex="-2" name="eid" id="eid" onChange="(this.value)">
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
                                    <?php } ?>


                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Print</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection