@extends('template.main')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Payrol Management</h3>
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
            
            <div id="hasil"></div>
            <div id="tabel_awal">
                <table class="table table-bordered" id="table_payroll">
                    <thead>
                        <tr>
                            <th>EID </th>
                            <th>Name</th>
                            <th>Branch</th>
                            <th>Dept</th>
                            <th>Title</th>
                            <th>Grade</th>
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
        $('#table_payroll').DataTable({
            "processing": true,
            "method": 'POST',
            "serverSide": true,
            "ajax": "{{ route('dashboard.payroll.data') }}",
            "columns": [
                {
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
                    "data": "grade"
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