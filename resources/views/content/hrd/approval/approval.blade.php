@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>List Approval Request</h3>
        </div>
    </div>
    <div class="clearfix"></div>


    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">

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
                <table class="table table-bordered" id="table_approval">
                    <thead>
                        <tr>
                            <th>ID </th>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Detail</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection


@section('script')
<script>
    $(document).ready(function() {
        $('#table_approval').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": {
                url: "{{ route('dashboard.approval.data') }}",
                data:{
                    eid: '<?=session()->get('eid') ?? 0 ?>'
                }
            },
            "columns": [
                {
                    "data": "reqid"
                },
                {
                    "data": "reqdt"
                },
                {
                    "data": "empname"
                },
                {
                    "data": "leavetype"
                },
                {
                    "data": "reason"
                },
                {
                    "data": "streqnm"
                },
                {
                    "data": "action",
                    "orderable": false,
                    "searchable": false
                }
            ]
        });
    });
</script>
@endsection