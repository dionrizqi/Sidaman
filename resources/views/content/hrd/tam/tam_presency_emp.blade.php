@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>TAM Presency</h3>
            <h3>{{@$get_emp->eid.' - '.@$get_emp->empname}}</h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <?php
                if (session()->get('level') == 'emp') {
                    echo '<a href="' . url('/user/tam/presency/'.$get_emp->eid) . '" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>;';
                } else {
                    echo '<a href="' . url('/dashboard/tam/presency/'.$get_emp->eid) . '" class="btn btn-primary btn-large"><i class="fa fa-arrow-left"></i> Back</a>;';
                } ?>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <input type="hidden" type="text" id="veid" name="veid" readonly class="form-control col-md-7 col-xs-12" value="{{ @$get_emp->empname }}">
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12" hidden>
                <!-- <input type="text" required="required" class="form-control" placeholder="Search" id="txtcari"> -->
            </div>
            <div class="row" id="form_add">
                <div class="col-md-12 col-sm-12 col-xs-12">
                </div>
            </div>
            <div id="hasil"></div>
            <div id="tabel_awal">
                <table class="table table-bordered" id="table_tam_emp">
                    <thead>
                        <tr>
                            <th>Date </th>
                            <th>Day </th>
                            <th>Employee Name </th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Duration</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($get_all as $row) {
                        ?>
                            <tr <?php if ($row->sday == 'Saturday' or $row->sday == 'Sunday' or $row->csid == 0) { ?> class="danger" <?php } else { ?> class="default" <?php } ?>>
                                <td><?php echo $row->presdate; ?></td>
                                <td><?php echo $row->sday; ?></td>
                                <td><?php echo $row->empname; ?></td>
                                <td><?php echo $row->timein; ?></td>
                                <td><?php echo $row->timeout; ?></td>
                                <td><?php echo $row->duration; ?></td>
                                <td><?php echo $row->remark; ?></td>

                            <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/buttons/3.2.3/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('#table_tam_emp').DataTable({
            responsive: true,
            paging: false,
            buttons: [
                'copy', 'excel', 'csv','pdf'
            ],
            layout: {
                topStart: 'buttons'
            }
        });
    });
</script>
@endsection