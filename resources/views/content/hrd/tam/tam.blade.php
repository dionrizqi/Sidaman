@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Time Attendance Management</h3>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="x_content">
            <div class="col-md-6 col-sm-6 col-xs-12">
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <input type="hidden" type="text" id="veid" name="veid" readonly class="form-control col-md-7 col-xs-12" value="{{ session()->get('eid') }}">
            </div>
            <div id="hasil"></div>
            <div id="tabel_awal">
                <table class="table table-bordered" id="table_tam">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>EID </th>
                            <th>Name</th>
                            <th>Branch</th>
                            <th>Dept</th>
                            <th>Title</th>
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
        $('#table_tam').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": "{{ route('dashboard.tam.data') }}",
            "columns": [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                }, {
                    "data": "eid"
                },
                {
                    "data": "empname"
                },
                {
                    "data": "branch"
                },
                {
                    "data": "dept"
                },
                {
                    "data": "title"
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