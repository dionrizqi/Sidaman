@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>TAM Leave</h3>
            <h3>{{@$get_emp->eid.' - '.@$get_emp->empname}}</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <?php
                if (session()->get('level') == 'emp') {
                    echo '<a href="' . url('/user/tam') . '" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>;';
                } else {
                    echo '<a href="' . url('/dashboard/tam') . '" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>;';
                } ?>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <!-- <input type="text" required="required" class="form-control" placeholder="Search" id="txtcari"> -->
            </div>
            <div class="row" id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">

                </div>
            </div>
            <div id="hasil"></div>

            <div id="tabel_awal">
                <h3><?php echo "Summary Leave"; ?></h3>
                <table class="table datatables table-bordered">
                    <thead>
                        <tr>
                            <th>Type </th>
                            <th>Description</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($get_summary as $rowS) {
                        ?>
                            <tr>
                                <td><?php echo $rowS->leavetype; ?></td>
                                <td><?php echo $rowS->msdesc; ?></td>
                                <td><?php echo $rowS->st; ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div id="tabel_awal">
                <h3><?php echo "Detail Leave"; ?></h3>
                <table class="table datatables table-bordered">
                    <thead>
                        <tr>
                            <th>Start </th>
                            <th>End</th>
                            <th>Duration</th>
                            <th>Description</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($get_detail as $rowD) {
                        ?>
                            <tr>
                                <td><?php echo $rowD->startdt; ?></td>
                                <td><?php echo $rowD->startdt; ?></td>
                                <td><?php echo $rowD->duration; ?></td>
                                <td><?php echo $rowD->sdesc; ?></td>
                                <td><?php echo $rowD->reason; ?></td>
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
@endsection