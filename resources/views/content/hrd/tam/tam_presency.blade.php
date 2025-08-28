@extends('template.main')

@section('content')

<?php
if (session()->get('level') == 'emp') {
    $url = 'user';
} else {
    $url = 'dashboard';
} ?>
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>TAM Presency</h3>
            <h3>{{ @$get_emp->eid .' - '. @$get_emp->empname }}</h3>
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
                <input type="hidden" type="text" id="veid" name="veid" readonly class="form-control col-md-7 col-xs-12" value="">

            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <!-- <input type="text" required="required" class="form-control" placeholder="Search" id="txtcari"> -->
            </div>
            <div id="hasil"></div>
            <div id="tabel_awal">
                <table class="table table-bordered" id="table_tam_pres">
                    <thead>
                        <tr>
                            <th>Process </th>
                            <th>Year </th>
                            <th>Month </th>
                            <th>WD Standard </th>
                            <th>Workday</th>
                            <th>Absency</th>
                            <th>WH Standard</th>
                            <th>Work Hours</th>
                            <th>Late</th>
                        </tr>
                    </thead>
                    <tbody>

                </table>
            </div>
        </div>
    </div>
</div>
@endsection


@section('script')
<script>
    $(document).ready(function() {
        $('#table_tam_pres').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": {
                url: "{{ route('dashboard.tam.presency.data') }}",
                data: {
                    eid: '<?= $get_emp->eid ?>'
                }
            },
            "columns": [{
                    "data": "action",
                    "orderable": false,
                    "searchable": false
                }, {
                    "data": "swday"
                },
                {
                    "data": "swday"
                },
                {
                    "data": "stotalwd"
                },
                {
                    "data": "stotemp"
                },
                {
                    "data": "stotleave"
                },
                {
                    "data": "stdworkhours"
                },
                {
                    "data": "workhours"
                },
                {
                    "data": "totallate"
                },
            ]
        });
    });
</script>
@endsection