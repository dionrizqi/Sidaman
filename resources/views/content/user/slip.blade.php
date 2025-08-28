@extends('template.main')

@section('content')
<div class="top_spasi">
    <div class="page-title">
        <div class="title_left">
            <h3>Slip</h3>
            <h3> {{ session()->get('eid') . ' - ' . session()->get('empname') }}</h3>
        </div>
    </div>
    <div class="clearfix"></div>



    <div id="hasil"></div>
    <div id="tabel_awal">
        <table class="table datatables table-bordered">
            <thead>
                <tr>
                    <th>Periode </th>

                    <th></th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>
@endsection