<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PayrollController extends Controller
{
    public function payroll()
    {
        return view('content.payroll.payroll');
    }
    public function payroll_data(Request $request)
    {
        $employee = DB::table('ms_employee as a')->select('a.*')
            ->leftJoin('ms_master as b', 'a.branch','=','b.msid')
            ->leftJoin('ms_master as c', 'a.dept','=','c.msid')
            ->where('b.mstype', 'branch')->where('c.mstype', 'dept')
            ->whereNull('a.resigndt')
            ->orderBy('a.eid', 'ASC')->get();

        return DataTables::of($employee)
            ->addIndexColumn()
            ->addColumn('action', function ($employee) {
                return '<a href="' . url('/dashboard/employee/edit/' . $employee->eid) . '" class="btn btn-primary" id="btn-edit"><i class="fa fa-search"></i> Edit</a>' .
                    '<a href="' . url('/dashboard/employee/resign/' . $employee->eid) . '" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
