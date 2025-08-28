<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class HrdController extends Controller
{
    protected $url;

    public function __construct()
    {
        if (session()->get('level') == 'emp') {
            $this->url = 'user';
        } else {
            $this->url = 'dashboard';
        }
    }

    public function dashboard()
    {
        return view('content.hrd.dashboard');
    }
    public function profile()
    {
        $get_jk = DB::table('ms_master as ms')
            ->select('ms.msid as comtabid', 'ms.msdesc as comtab_nm')
            ->where('ms.mstype', 'sex')->get();

        $get_sk = DB::table('ms_master as ms')
            ->select('ms.msid as comtabid', 'ms.msdesc as comtab_nm')
            ->where('ms.mstype', 'marstat')->get();

        return view('content.hrd.profile.profile', ['get_jk' => $get_jk, 'get_sk' => $get_sk]);
    }
    public function profile_update(Request $request)
    {

        $eid = $request->input('eid');
        $empname = $request->input('empname');
        $pob = $request->input('pob');
        $dob = $request->input('dob');
        $jk = $request->input('jk');
        $sk = $request->input('sk');
        $email = $request->input('email');
        $update_data = [
            'empname' => $empname,
            'dob' => $dob,
            'pob' => $pob,
            'sex' => $jk,
            'marital' => $sk,
            'email' => $email
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee')->where('eid', $eid)->update($update_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/profile')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function profile_contact()
    {
        $get_city = DB::table('ms_city as ms')->select('ms.cityid as comtabid', 'ms.citynm as comtab_nm')->get();
        $get_all = DB::table('ms_employee_contact')->select('*')->where('eid', session()->get('eid'))->get();
        return view('content.hrd.profile.contact', ['get_city' => $get_city, 'get_all' => $get_all]);
    }
    public function profile_contact_add(Request $request)
    {
        $address = $request->input('address');
        $city = $request->input('city');
        $phone = $request->input('phone');
        $mobile = $request->input('mobile');
        $eid = $request->input('eid');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $eid,
            'address' => $address,
            'city' => $city,
            'phone' => $phone,
            'mobile' => $mobile,
            'createby' => session()->get('username'),
            'cratedt' => date('Y-m-d H:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_contact')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/profile/contact')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function profile_contact_data()
    {
        $contact = DB::table('ms_employee_contact')->select('eid', 'address', 'city', 'phone', 'mobile')->get();
        return DataTables::of($contact)
            ->addColumn('action', function ($contact) {
                return '<button onclick="#" class="btn btn-primary btn-sm mr-3" data-toggle="modal" id="btn-edit" data-target="#update_master_data" ><i class="fas fa-pencil-alt"></i> Edit</button>' .
                    '<a href="#' . $contact->eid . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this item?\')"><i class="fas fa-trash"></i> Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function profile_contact_delete($id)
    {
        DB::table('ms_employee_contact')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function profile_education($id)
    {
        if (empty($id)) {
            $sid = session()->get('eid');
        } else {
            $sid = $id;
        }
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $sid)->first();
        $get_edu = DB::table('ms_master')->select('msid as comtabid', 'msdesc as comtab_nm')->where('mstype', 'EDULVL')->get();
        $get_all = DB::table('ms_employee_edu')->select('*')->where('eid', $sid)->get();
        return view('content.hrd.profile.education', ['get_edu' => $get_edu, 'get_all' => $get_all, 'get_emp' => $get_emp]);
    }
    public function profile_education_add(Request $request)
    {
        $eid = $request->input('eid');
        $institution = $request->input('institution');
        $major = $request->input('major');
        $year = $request->input('year');
        $level = $request->input('level');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $eid,
            'level' => $level,
            'institution' => $institution,
            'major' => $major,
            'syear' => $year,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d H:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_edu')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/profile/education/' . $eid)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function profile_education_delete($id)
    {
        DB::table('ms_employee_edu')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function profile_work()
    {
        $get_all = DB::table('ms_employee_work')->select('*')->where('eid', session()->get('eid'))->get();
        return view('content.hrd.profile.work', ['get_all' => $get_all]);
    }
    public function profile_work_add(Request $request)
    {
        $eid = $request->input('eid');
        $institution = $request->input('institution');
        $dept = $request->input('dept');
        $title = $request->input('title');
        $yrstart = $request->input('yrstart');
        $yrend = $request->input('yrend');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $eid,
            'dept' => $dept,
            'institution' => $institution,
            'title' => $title,
            'yrstart' => $yrstart,
            'yrend' => $yrend,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d H:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_work')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/profile/work')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function profile_work_delete($id)
    {
        DB::table('ms_employee_work')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function change_password()
    {
        return view('content.hrd.profile.change_password');
    }

    public function act_change_password(Request $request)
    {
        $pass = $request->input('pass');
        $id = $request->input('id');
        $update_data = [
            'password' => MD5($pass)
        ];
        DB::beginTransaction();
        try {
            DB::table('tbl_admin')->where('username', $id)->update($update_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/profile/change-password')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function profile_document($id = null)
    {
        if (empty($id)) {
            $sid = session()->get('eid');
        } else {
            $sid = $id;
        }
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $sid)->first();
        $get_type = DB::table('ms_master')->select('msid as comtabid', 'msdesc as comtab_nm')->where('mstype', 'DOCEMP')->get();
        $get_all = DB::table('ms_employee_doc')->select('*')->where('eid', $sid)->get();
        return view('content.hrd.profile.document_profile', ['get_type' => $get_type, 'get_all' => $get_all, 'get_emp' => $get_emp]);
    }
    public function profile_document_add(Request $request)
    {
        $eid = $request->input('eid');
        $uniqid = $request->input('uniqid');
        $jdoc = $request->input('jdoc');
        $fupload = $request->file('fupload');

        if ($fupload) {
            $randomFileName = uniqid() . '.' . $fupload->extension();
            $fupload->storeAs('upload/doc_profile', $randomFileName, 'public');
        } else {
            // Jika tidak ada gambar dimuat naik, tetapkan $randomFileName kepada string kosong
            $randomFileName = '';
        }
        $insert_data = [
            'eid' => $eid,
            'doccat' => $jdoc,
            'size' => $fupload->getSize(),
            'location' => 'storage/app/public/upload/doc_profile/' . $randomFileName,
            'name' => $randomFileName,
            'type' => $fupload->extension(),
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d H:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_doc')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/profile/document/' . $eid)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function profile_document_delete($id)
    {
        DB::table('ms_employee_doc')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function employee()
    {
        $get_jk = DB::table('ms_master')->select('*')->where('mstype', 'sex')->get();
        $get_rel = DB::table('ms_master')->select('*')->where('mstype', 'REL')->get();
        $get_sk = DB::table('ms_master')->select('*')->where('mstype', 'MARSTAT')->get();
        $get_st = DB::table('ms_master')->select('*')->where('mstype', 'empstat')->get();
        $get_br = DB::table('ms_master')->select('*')->where('mstype', 'BRANCH')->get();
        $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->get();
        return view('content.hrd.employee.employee', ['get_jk' => $get_jk, 'get_sk' => $get_sk, 'get_rel' => $get_rel, 'get_st' => $get_st, 'get_br' => $get_br, 'get_dept' => $get_dept]);
    }
    public function employee_add(Request $request)
    {
        $nik = $request->input('nik');
        $empname = $request->input('empname');
        $dob = $request->input('dob');
        $pob = $request->input('pob');
        $sex = $request->input('sex');
        $religion = $request->input('religion');
        $marstat = $request->input('marstat');
        $empstat = $request->input('empstat');
        $title = $request->input('title');
        $branch = $request->input('branch');
        $dept = $request->input('dept');
        $email = $request->input('email');
        $joindt = $request->input('joindt');

        $insert_data = [
            'eid' => $nik,
            'nik' => $nik,
            'empname' => $empname,
            'title' => $title,
            'pob' => $pob,
            'branch' => $branch,
            'dept' => $dept,
            'sex' => $sex,
            'religion' => $religion,
            'marstat' => $marstat,
            'empstat' => $empstat,
            'dob' => $dob,
            'joindt' => $joindt,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d'),
            'email' => $email
        ];

        DB::beginTransaction();

        try {
            DB::table('ms_employee')->insert($insert_data);

            $get_last = DB::table('ms_employee')
                ->select(
                    'eid',
                    DB::raw("
        concat(left(upper(replace(replace(empname,' ',''),'.','')),6),
        date_format(dob,'%y%m')) as uname,
        md5(date_format(dob,'%d%m%y')) as password
        ")
                )
                ->where('eid', $nik)->first();

            $insert_admin = DB::table('tbl_admin')->insert([
                'id_peg' => $get_last->eid,
                'username' => $get_last->uname,
                'password' => $get_last->password,
                'level' => 'emp',
                'eid' => $get_last->eid,
                'is_active' => 1
            ]);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/employee')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_data()
    {
        $employee = DB::table('ms_employee')->select('*')->orderBy('empname', 'ASC')->get();
        return DataTables::of($employee)
            ->addIndexColumn()
            ->addColumn('action', function ($employee) {
                return '<a href="' . url('/dashboard/employee/edit/' . $employee->eid) . '" class="btn btn-primary" id="btn-edit"><i class="fa fa-search"></i> Edit</a>' .
                    // '<a href="#" class="btn btn-warning"><i class="fa fa-send"></i> UserID</a>' .
                    '<a href="' . url('/dashboard/employee/resign/' . $employee->eid) . '" class="btn btn-primary"><i class="fa fa-search"></i> Resign</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function employee_edit($id)
    {
        $get_jk = DB::table('ms_master')->select('*')->where('mstype', 'sex')->get();
        $get_rel = DB::table('ms_master')->select('*')->where('mstype', 'REL')->get();
        $get_sk = DB::table('ms_master')->select('*')->where('mstype', 'MARSTAT')->get();
        $get_st = DB::table('ms_master')->select('*')->where('mstype', 'empstat')->get();
        $get_br = DB::table('ms_master')->select('*')->where('mstype', 'BRANCH')->get();
        $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->get();
        $get_par = DB::table('ms_employee')->select('eid as comtabid', 'empname as comtab_nm')->orderBy('empname', 'ASC')->get();
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        return view('content.hrd.employee.employee_edit', ['get_par' => $get_par, 'get_emp' => $get_emp, 'get_jk' => $get_jk, 'get_sk' => $get_sk, 'get_rel' => $get_rel, 'get_st' => $get_st, 'get_br' => $get_br, 'get_dept' => $get_dept]);
    }
    public function employee_resign($id)
    {
        $get_jk = DB::table('ms_master')->select('*')->where('mstype', 'sex')->get();
        $get_rel = DB::table('ms_master')->select('*')->where('mstype', 'REL')->get();
        $get_sk = DB::table('ms_master')->select('*')->where('mstype', 'MARSTAT')->get();
        $get_st = DB::table('ms_master')->select('*')->where('mstype', 'empstat')->get();
        $get_br = DB::table('ms_master')->select('*')->where('mstype', 'BRANCH')->get();
        $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->get();
        $get_par = DB::table('ms_employee')->select('eid as comtabid', 'empname as comtab_nm')->orderBy('empname', 'ASC')->get();
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        return view('content.hrd.employee.employee_resign', ['get_par' => $get_par, 'get_emp' => $get_emp, 'get_jk' => $get_jk, 'get_sk' => $get_sk, 'get_rel' => $get_rel, 'get_st' => $get_st, 'get_br' => $get_br, 'get_dept' => $get_dept]);
    }

    public function employee_act_edit(Request $request)
    {
        $id = $request->input('id');
        $parentid = $request->input('parentid');
        $empname = $request->input('empname');
        $dob = $request->input('dob');
        $pob = $request->input('pob');
        $sex = $request->input('sex');
        $religion = $request->input('religion');
        $marstat = $request->input('marstat');
        $empstat = $request->input('empstat');
        $title = $request->input('title');
        $branch = $request->input('branch');
        $dept = $request->input('dept');
        $email = $request->input('email');
        $joindt = $request->input('joindt');
        $address = $request->input('address');
        $grade = $request->input('grade');

        $update_data = [
            'empname' => $empname,
            'title' => $title,
            'pob' => $pob,
            'branch' => $branch,
            'dept' => $dept,
            'sex' => $sex,
            'religion' => $religion,
            'marstat' => $marstat,
            'empstat' => $empstat,
            'dob' => $dob,
            'joindt' => $joindt,
            'editby' => session()->get('username'),
            'editdt' => date('Y-m-d'),
            'email' => $email,
            'parentid' => $parentid,
            'address' => $address,
            'grade' => $grade,
        ];
        DB::beginTransaction();

        try {
            DB::table('ms_employee')->where('eid', $id)->update($update_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/employee/edit/' . $id)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_act_resign(Request $request)
    {
        $resigndt = $request->input('resigndt');
        $id = $request->input('id');
        $update_data = [
            'resigndt' => $resigndt,
            'editby' => session()->get('username'),
            'editdt' => date('Y-m-d')
        ];
        DB::beginTransaction();

        try {
            DB::table('ms_employee')->where('eid', $id)->update($update_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/employee/resign/' . $id)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_pid($id)
    {
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        $get_pid = DB::table('ms_master')->select('*')->where('mstype', 'PID')->get();
        return view('content.hrd.employee.employee_pid', ['get_emp' => $get_emp, 'get_pid' => $get_pid, 'id' => $id]);
    }
    public function employee_pid_add(Request $request)
    {
        $id = $request->input('eid');
        // $empname = $request->input('empname');
        $idno = $request->input('idno');
        $idtype = $request->input('idtype');
        $issuedt = $request->input('issuedt');
        $expireddt = $request->input('expireddt');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $id,
            'idtype' => $idtype,
            'idno' => $idno,
            'issuedt' => date("Y-m-d", strtotime($issuedt)),
            'expireddt' => date("Y-m-d", strtotime($expireddt)),
            'createby' => session()->get('username'),
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_id')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/employee/pid/' . $id)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_pid_data(Request $request)
    {
        $id = $request->input('eid');
        $pid = DB::table('ms_employee_id')->select('*')->where('eid', $id)->get();
        return DataTables::of($pid)
            ->addIndexColumn()
            ->addColumn('action', function ($pid) {
                return '<a href="#" onclick="passValue(\'' . $pid->idno . '\', \'' . $pid->idtype . '\' , \'' . $pid->issuedt . '\' ,\'' . $pid->expireddt . '\',\'' . $pid->id . '\')" class="btn btn-default" id="btn-edit"><i class="fa fa-search"></i> Edit</a>' .
                    '<a href="' . url('/dashboard/employee/pid-delete/' . $pid->id) . '" class="btn btn-danger"><i class="fa fa-search"></i> Hapus</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function employee_pid_delete($id)
    {
        DB::table('ms_employee_id')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function employee_dependent($id)
    {
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        $get_jk = DB::table('ms_master')->select('*')->where('mstype', 'sex')->get();
        $get_rel = DB::table('ms_master')->select('*')->where('mstype', 'relation')->get();
        $get_all = DB::table('ms_employee_dep')->select('*')->where('eid', $id)->get();
        return view('content.hrd.employee.employee_dependent', ['get_emp' => $get_emp, 'get_jk' => $get_jk, 'get_rel' => $get_rel, 'get_all' => $get_all]);
    }
    public function employee_dependent_add(Request $request)
    {
        $id = $request->input('eid');
        $depname = $request->input('depname');
        $relation = $request->input('relation');
        $dob = $request->input('dob');
        $sex = $request->input('sex');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $id,
            'depname' => $depname,
            'relation' => $relation,
            'sex' => $sex,
            'dob' => date("Y-m-d", strtotime($dob)),
            'createdt' => date('Y-m-d H:i:s'),
            'createby' => session()->get('username'),
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_dep')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/employee/dependent/' . $id)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_dependent_delete($id)
    {
        DB::table('ms_employee_dep')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function employee_promotion($id)
    {
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        $get_all = DB::table('ms_employee_promo')->select('*')->where('eid', $id)->where('ptype', 'prom')->get();
        return view('content.hrd.employee.employee_promotion', ['get_emp' => $get_emp, 'get_all' => $get_all]);
    }
    public function employee_promotion_add(Request $request)
    {
        $id = $request->input('eid');
        $prevcd = $request->input('prevcd');
        $ptype = $request->input('ptype');
        $nextcd = $request->input('nextcd');
        $effective = $request->input('effective');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $id,
            'ptype' => $ptype,
            'previous' => $prevcd,
            'next' => $nextcd,
            'effective' => date("Y-m-d", strtotime($effective)),
            'createdt' => date('Y-m-d H:i:s'),
            'createby' => session()->get('username'),
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_promo')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/employee/promotion/' . $id)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_promotion_delete($id)
    {
        DB::table('ms_employee_promo')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function employee_mutation($id)
    {
        $get_emp = DB::table('ms_employee as a')->select('a.*', 'b.msdesc')->leftJoin('ms_master as b', 'b.msid', '=', 'a.dept')->where('a.eid', $id)->first();
        $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->get();
        $get_all = DB::table('ms_employee_promo')->select('*')->where('eid', $id)->where('ptype', 'mutation')->get();
        return view('content.hrd.employee.employee_mutation', ['get_emp' => $get_emp, 'get_all' => $get_all, 'get_dept' => $get_dept]);
    }
    public function employee_mutation_add(Request $request)
    {
        $id = $request->input('eid');
        $prevcd = $request->input('prevcd');
        $ptype = $request->input('ptype');
        $nextcd = $request->input('nextcd');
        $effective = $request->input('effective');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'eid' => $id,
            'ptype' => $ptype,
            'previous' => $prevcd,
            'next' => $nextcd,
            'effective' => date("Y-m-d", strtotime($effective)),
            'createdt' => date('Y-m-d H:i:s'),
            'createby' => session()->get('username'),
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_employee_promo')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::table('ms_employee')->where('eid', $id)->update(['dept' => $nextcd]);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/employee/mutation/' . $id)->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function employee_mutation_delete($id)
    {
        DB::table('ms_employee_promo')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function presency()
    {
        $get_emp_sel = DB::table('ms_employee')->select('*')->get();
        $get_pres = DB::table('ms_master')->select('*')->where('mstype', 'pres')->get();
        return view('content.hrd.presency.presency', ['get_emp_sel' => $get_emp_sel, 'get_pres' => $get_pres]);
    }
    public function presency_add(Request $request)
    {
        $leave_id = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'leaveid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'leaveid')->increment('lastno', 1);

        $nourut = $leave_id->seqno;
        $eid = $request->input('eid');
        $ltype = $request->input('ltype');
        $startdt = $request->input('startdt');
        $starttime = $request->input('starttime');
        $reason = $request->input('reason');
        $streq = $request->input('streq');
        $sid = substr($startdt, 0, 10);
        $ssid = str_replace('-', '', $sid);
        $parentid = DB::table('ms_employee')->select('parentid')->where('eid', $eid)->first();
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $eid)->first();
        $uniqid = $request->input('uniqid');

        if ($ltype == 'ABS') {
            $sstreq = 3;
        } else {
            $sstreq = $streq;
        }

        $insert_data = [
            'leaveid' => $nourut,
            'eid' => $eid,
            'leavetype' => $ltype,
            'startdt' => $startdt . ' ' . $starttime,
            'enddt' => $startdt . ' ' . $starttime,
            'reason' => $reason,
            'duration' => 0,
            'streq' => $sstreq,
            'sid' => $ssid,
            'parentid' => $parentid->parentid,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d'),
        ];

        DB::beginTransaction();

        try {
            DB::table('tr_leave')->updateOrInsert(['leaveid' => $uniqid], $insert_data);
            DB::table('tmp_presency')->updateOrInsert(['sid' => $ssid, 'eid' => $eid],[
                'eid' => $eid,
                'stimein' => $startdt . ' ' . $starttime,
                'stimeout' => $startdt . ' ' . $starttime,
                'sid' => $ssid,
                'nik' => $get_emp->nik
            ]);
            DB::table('tr_tam_dtl')->updateOrInsert(['sid' => $ssid, 'eid' => $eid],[
                'eid' => $eid,
                'sid' => $ssid,
                'presdate' => $startdt
            ]);
            DB::table('ms_workday')->updateOrInsert(['sid' => $ssid], [
                'sid' => $ssid,
                'sdate' => $startdt
            ]);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/presency')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function presency_data(Request $request)
    {
        $type = $request->input('etype');
        $eid = $request->input('eid');
        $get_type = DB::table('ms_master')->select('msid')->where('mstype', $type)->get();
        $arrayType = array_map(function ($item) {
            return (array)$item;
        }, $get_type->toArray());

        if ($type == 'pres') {
            $urls = '/dashboard/presency/delete/';
        } else if ($type == 'leave') {
            $urls = '/dashboard/leave/delete/';
        } else {
            $urls = '/dashboard/presency/delete/';
        }
        $presency = DB::table('tr_leave as a')
            ->select('a.*', 'b.empname', 'c.msdesc')
            ->leftJoin('ms_employee as b', 'a.eid', '=', 'b.eid')
            ->leftJoin('ms_master as c', 'c.msid', '=', 'a.streq');

        // if (session()->get('level') == 'admin' || session()->get('level') == 'shr') {
        //     $presency->whereIn('a.streq', [2, 3]);
        // } else {
        //     $presency->whereIn('a.streq', [1])
        //         ->where('a.eid', session()->get('eid'));
        // }
        if (session()->get('level') == 'emp') {
            $presency->where('a.eid', $eid);
        }
        $presency->whereIn('a.leavetype', $arrayType)->orderBy('a.leaveid', 'ASC')->get();

        return DataTables::of($presency)
            ->addIndexColumn()
            ->addColumn('action', function ($presency) use ($urls) {
                if (session()->get('level') != 'emp') {
                    return '<a href="#" onclick="passValue(\'' . $presency->leaveid . '\', \'' . $presency->eid . '\' , \'' . $presency->leavetype . '\' ,\'' . $presency->startdt . '\',\'' . $presency->enddt . '\',\'' . $presency->duration . '\',\'' . $presency->reason . '\')" class="btn btn-default" id="btn-edit"><i class="fa fa-search"></i> Edit</a>' .
                        '<a href="' . url($urls . $presency->leaveid) . '" class="btn btn-danger"><i class="fa fa-search"></i> Hapus</a>';
                } else {
                    return '';
                }
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function presency_delete($id)
    {
        DB::table('tr_leave')->where('leaveid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function leave()
    {
        $get_emp_sel = DB::table('ms_employee')->select('*')->get();
        $get_pres = DB::table('ms_master')->select('*')->where('mstype', 'leave')->get();
        return view('content.hrd.leave.leave', ['get_emp_sel' => $get_emp_sel, 'get_pres' => $get_pres]);
    }
    public function leave_add(Request $request)
    {
        $leave_id = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'leaveid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'leaveid')->increment('lastno', 1);

        $nourut = $leave_id->seqno;
        $eid = $request->input('eid');
        $ltype = $request->input('ltype');
        $startdt = $request->input('startdt');
        $enddt = $request->input('enddt');
        $reason = $request->input('reason');
        $streq = $request->input('streq');
        $duration = $request->input('duration');
        $sid = substr($startdt, 0, 10);
        $ssid = str_replace('-', '', $sid);
        $parentid = DB::table('ms_employee')->select('parentid')->where('eid', $eid)->first();
        $uniqid = $request->input('uniqid');

        $insert_data = [
            'leaveid' => $nourut,
            'eid' => $eid,
            'leavetype' => $ltype,
            'startdt' => date("Y-m-d", strtotime($startdt)),
            'enddt' => date("Y-m-d", strtotime($enddt)),
            'reason' => $reason,
            'duration' => $duration,
            'streq' => $streq,
            'sid' => $ssid,
            'parentid' => $parentid->parentid,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d'),
        ];

        DB::beginTransaction();

        try {
            DB::table('tr_leave')->updateOrInsert(['leaveid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/leave')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function leave_delete($id)
    {
        DB::table('tr_leave')->where('leaveid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function tam()
    {
        return view('content.hrd.tam.tam');
    }
    public function tam_data()
    {
        $employee = DB::table('ms_employee')->select('*')->orderBy('empname', 'ASC')->get();
        return DataTables::of($employee)
            ->addIndexColumn()
            ->addColumn('action', function ($employee) {
                return '<a href="' . url('/dashboard/tam/presency/' . $employee->eid) . '" class="btn btn-primary"><i class="fa fa-search"></i> Presency</a>' .
                    '<a href="' . url('/dashboard/tam/leave/' . $employee->eid) . '" class="btn btn-primary"><i class="fa fa-search"></i> Leave</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function tam_presency($id)
    {
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        return view('content.hrd.tam.tam_presency', ['get_emp' => $get_emp]);
    }
    public function tam_leave($id)
    {
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();

        $get_summary = DB::table(DB::raw("(select a.eid,a.leavetype,sum(duration) st from tr_leave a where a.eid='$id' group by a.eid,a.leavetype) as aa"))
            ->select(DB::raw("aa.leavetype, ab.msdesc, aa.st"))
            ->leftJoin('ms_master as ab', 'ab.msid', '=', 'aa.leavetype')
            ->orderBy('aa.leavetype', 'ASC')->get();

        $get_detail = DB::table('tr_leave as a')
            ->select('a.startdt', 'a.duration', 'a.leavetype', 'b.msdesc as sdesc', 'a.reason')
            ->join('ms_master as b', function ($join) {
                $join->on('b.msid', '=', 'a.leavetype');
                $join->on('b.mstype', '=', DB::raw("'leave'"));
            })
            ->where('a.eid', $id)->orderBy('a.startdt', 'ASC')->get();

        return view('content.hrd.tam.tam_leave', ['get_emp' => $get_emp, 'get_summary' => $get_summary, 'get_detail' => $get_detail]);
    }
    public function tam_presency_data(Request $request)
    {
        $eid = $request->input('eid');
        $tamp = DB::table(DB::raw("(select left(sid,6) swday,sum(wdstatus) stotalwd from ms_workday group by left(sid,6)) as aa"))
            ->select(DB::raw("aa.swday, aa.stotalwd, ab.stotemp, ac.stotleave, aa.stotalwd*8 as stdworkhours, shour as workhours, totallate"))
            ->leftJoin(DB::raw("(select eid,left(sid,6) swday,count(sid) stotemp, 0 as totallate  from tmp_presency 
        where eid='$eid' group by  left(sid,6),eid) as ab"), 'aa.swday', '=', 'ab.swday')
            ->leftJoin(DB::raw("(select left(sid,6) swday,count(sid) stotleave  from tr_leave  
        where eid='$eid' group by  left(sid,6),eid ) as ac"), 'ac.swday', '=', 'aa.swday')
            ->leftJoin(DB::raw("(select  a.eid,left(a.sid,6) swday,round(sum(substr(timediff(a.stimeout,a.stimein),1,2))+sum(substr(timediff(a.stimeout,a.stimein),4,2))/60,0) shour
        from tmp_presency a where a.eid='$eid' and a.sid like '2018%' group by a.eid,left(a.sid,6)) as ad"), function ($join) {
                $join->on('ad.eid', '=', 'ab.eid');
                $join->on('ad.swday', '=', 'ab.swday');
            })
            ->whereRaw("aa.swday <= REPLACE(now(),'-','')")
            ->orderBy('aa.swday', 'DESC')->get();


        return DataTables::of($tamp)
            ->addIndexColumn()
            ->addColumn('action', function ($tamp) use ($eid) {
                return '<a href="' . url('/' . $this->url . '/tam/presency-emp/' . $eid . '?month=' . $tamp->swday) . '" class="btn btn-primary"><i class="fa fa-search"></i> Detail</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function tam_presency_emp($id)
    {
        $smonth = request()->month;
        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $id)->first();
        $get_all = DB::table('tr_tam_dtl as a')
            ->select(DB::raw("case when c.sid is null then 1 else 0 end as csid, 
            a.eid, e.empname, a.presdate, a.timein, a.timeout, timediff(a.timeout,a.timein) as duration,
            CASE when c.sid is null then b.reason else c.description end  
            as remark, dayname(a.presdate) as sday , DAYOFWEEK(a.presdate) as dnum"))
            ->leftJoin('tr_leave as b', function ($join) {
                $join->on('a.sid', '=', 'b.sid');
                $join->on('a.eid', '=', 'b.eid');
            })
            ->leftJoin('ms_holiday as c', 'c.sid', '=', 'a.sid')
            ->leftJoin('ms_employee as e', 'e.eid', '=', 'a.eid')
            ->where('a.eid', $id)
            ->where('a.sid', 'like', '%' . $smonth . '%')
            ->orderBy('a.presdate', 'ASC')->get();

        return view('content.hrd.tam.tam_presency_emp', ['get_emp' => $get_emp, 'get_all' => $get_all, 'smonth' => $smonth]);
    }

    public function it_request()
    {
        $get_it = DB::table('ms_master')->select('*')->where('mstype', 'ITREQ')->get();
        if (session()->get('level') == 'emp') {
            $get_all = DB::table('tr_request as a')->select('a.*', 'c.msdesc as subjectnm', 'd.msdesc as statreq')
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.ufield2', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'ITREQ'"));
                })
                ->leftJoin('ms_master as d', function ($join) {
                    $join->on('a.streq', '=', 'd.msid');
                    $join->on('d.mstype', '=', DB::raw("'STREQ'"));
                })->where('a.subjectid', 'ITREQ')->where('a.streq', 1)->where('a.eid', session()->get('eid'))->get();
        } else {
            $get_all = DB::table('tr_request as a')->select('a.*', 'c.msdesc as subjectnm', 'd.msdesc as statreq')
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.ufield2', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'ITREQ'"));
                })
                ->leftJoin('ms_master as d', function ($join) {
                    $join->on('a.streq', '=', 'd.msid');
                    $join->on('d.mstype', '=', DB::raw("'STREQ'"));
                })->where('a.subjectid', 'ITREQ')->where('a.streq', 1)->get();
        }

        return view('content.hrd.it_request.it_request', ['get_it' => $get_it, 'get_all' => $get_all]);
    }

    public function it_request_add(Request $request)
    {
        $request_id = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'reqid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'reqid')->increment('lastno', 1);

        $nourut = $request_id->seqno;
        $eid = $request->input('eid');
        $purctype = $request->input('purctype');
        $empname = $request->input('empname');
        $startdt = $request->input('startdt');
        $reason = $request->input('reason');
        $remarkuser = $request->input('remarkuser');
        $uniqid = $request->input('uniqid');
        $parentid = DB::table('ms_employee')->select('parentid')->where('eid', $eid)->first();
        $parentname = @DB::table('ms_employee')->select('empname')->where('parentid', $parentid->parentid)->first();

        $insert_data = [
            'requestid' => $nourut,
            'subjectid' => 'ITREQ',
            'remarkuser' => $remarkuser,
            'deptto' => 'ITD',
            'dor' => date('Y-m-d H:i:s'),
            'streq' => 1,
            'eid' => $eid,
            'empname' => $empname,
            'parentid' => $parentid->parentid ?? '',
            'parentname' => $parentname->empname ?? '',
            'ufield1' => $reason,
            'reason' => $reason,
            'startdt' => $startdt,
            'enddt' => NULL,
            'duration' => 0,
            'cost' => 0,
            'ufield2' => $purctype,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d'),
        ];

        DB::beginTransaction();

        try {
            DB::table('tr_request')->updateOrInsert(['requestid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/it-request')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function it_request_delete($id)
    {
        DB::table('tr_request')->where('requestid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function it_request_edit($id)
    {
        $get_detail = DB::table("tr_request as a")->select('a.*', 'b.empname', 'c.msdesc as dept', 'd.msdesc as branch')
            ->leftJoin('ms_employee as b', 'a.eid', '=', 'b.eid')
            ->leftJoin('ms_master as c', function ($join) {
                $join->on('c.msid', '=', 'b.dept');
                $join->on('c.mstype', '=', DB::raw("'DEPT'"));
            })
            ->leftJoin('ms_master as d', function ($join) {
                $join->on('d.msid', '=', 'b.branch');
                $join->on('d.mstype', '=', DB::raw("'BRANCH'"));
            })
            ->where('a.requestid', $id)->first();
        $get_subject_a = DB::table('tbl_subject')->select('*')->get();
        $get_subject_b = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->whereIn('msid', ['HRG', 'ITD'])->get();
        return view('content.hrd.it_request.it_request_edit', ['get_detail' => $get_detail, 'get_subject_a' => $get_subject_a, 'get_subject_b' => $get_subject_b]);
    }
    public function it_request_act_edit(Request $request)
    {
        $reason = $request->input('reason');
        $remarkuser = $request->input('remarkuser');
        $uniqid = $request->input('id');
        $update_data = [
            'remarkuser' => $remarkuser,
            'ufield1' => $reason,
            'reason' => $reason,
            'enddt' => NULL,
            'duration' => 0,
            'cost' => 0,
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_request')->where('requestid', $uniqid)->update($update_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/' . $this->url . '/it-request')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function approval()
    {
        return view('content.hrd.approval.approval');
    }
    public function approval_data(Request $request)
    {
        $eid = $request->input('eid');
        if (session()->get('level') == 'emp') {
            $con_a = " and (a.parentid='$eid' or a.eid='$eid') ";
            $con_b = " where a.parentid='$eid' ";
        } else {
            $con_a = '';
            $con_b = '';
        }
        $approval = DB::table(DB::raw(
            "
        (
            SELECT 
                a.leaveid reqid, a.eid, c.empname, b.msdesc leavetype, CONCAT(date_format(a.startdt,'%Y-%m-%d'), ' s/d ', date_format(a.enddt,'%Y-%m-%d')) reqdt, a.streq, a.reason, b.mstype reqtipe
            FROM tr_leave a 
            INNER JOIN ms_master b on b.msid=a.leavetype and  b.mstype in ('leave','PRES') 
            INNER JOIN ms_employee c on c.eid=a.eid where a.streq='1' 
            " . $con_a . " 
            UNION 
            SELECT 
                a.requestid reqid, a.eid, c.empname, b.msdesc leavetype, CONCAT(date_format(a.startdt,'%Y-%m-%d'), ' s/d ', date_format(a.enddt,'%Y-%m-%d')) reqdt, a.streq, a.reason, b.mstype reqtipe
            FROM tr_request a
            INNER JOIN ms_master b on a.subjectid=b.msid 
            INNER JOIN ms_employee c on c.eid=a.eid 
            " . $con_b . " 
        ) as aa"
        ))->select('aa.*', 'ab.msdesc as streqnm')
            ->join('ms_master as ab', function ($join) {
                $join->on('ab.msid', '=', 'aa.streq');
                $join->on('ab.mstype', '=', DB::raw("'STREQ'"));
            })->whereIn('aa.streq', ['1', 1])->get();
        return DataTables::of($approval)
            ->addIndexColumn()
            ->addColumn('action', function ($approval) {
                return '<a href="' . url('/' . $this->url . '/approval/accept/' . $approval->reqid . '?type=' . $approval->reqtipe) . '" class="btn btn-sm btn-default"><i class="fa fa-search"></i> Approve</a>' .
                    '<a href="' . url('/' . $this->url . '/approval/reject/' . $approval->reqid . '?type=' . $approval->reqtipe) . '" class="btn btn-sm btn-default"><i class="fa fa-search"></i> Reject</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function approval_accept($id)
    {
        $stipe = request()->type;
        if ($stipe == 'LEAVE') {
            $qtype = "
                (
                    SELECT
                        a.leaveid as reqid,
                        a.eid,
                        c.empname,
                        b.msdesc mdesc,
                        a.startdt reqdt,
                        a.streq,
                        CONCAT( 'Mulai dari tanggal \n', a.startdt, ' s/d ', a.enddt, '\t\nSelama ', a.duration, ' hari, \t\n', a.reason ) smemo 
                    FROM
                        tr_leave a
                        INNER JOIN ms_master b ON b.msid = a.leavetype 
                        AND b.mstype = 'LEAVE'
                        INNER JOIN ms_employee c ON c.eid = a.eid 
                    WHERE
                        a.leaveid = '$id' 
                ) as aa
            ";
        } else {
            $qtype = "
                (
                    SELECT
                        a.leaveid reqid, 
                        a.eid, 
                        c.empname, 
                        b.msdesc mdesc,
                        date_format(a.startdt,'%Y-%m-%d') reqdt, 
                        a.streq,
                        CONCAT( 'Pada tanggal \n', a.startdt, ' dengan alasan , \t\n', a.reason ) smemo 
                    FROM
                        tr_leave a
                        LEFT JOIN ms_master b on a.leavetype = b.msid 
                        AND b.mstype = 'PRES'
                        LEFT JOIN ms_employee c on c.eid=a.eid 
                    WHERE
                        a.leaveid = '$id'
                ) as aa
            ";
        }
        $get_detail = DB::table(DB::raw($qtype))
            ->select(
                'aa.reqid',
                'aa.eid',
                'aa.empname',
                'aa.mdesc',
                'aa.reqdt',
                'aa.streq',
                'aa.smemo',
                'ab.msdesc as streqnm',
                'ad.msdesc as deptnm',
                'ae.msdesc as branchnm'
            )
            ->join('ms_master as ab', function ($join) {
                $join->on('ab.msid', '=', 'aa.streq');
                $join->on('ab.mstype', '=', DB::raw("'STREQ'"));
            })
            ->join('ms_employee as ac', 'ac.eid', '=', 'aa.eid')
            ->leftJoin('ms_master as ad', function ($join) {
                $join->on('ad.msid', '=', 'ac.dept');
                $join->on('ad.mstype', '=', DB::raw("'DEPT'"));
            })
            ->leftJoin('ms_master as ae', function ($join) {
                $join->on('ae.msid', '=', 'ac.branch');
                $join->on('ae.mstype', '=', DB::raw("'BRANCH'"));
            })->first();
        return view('content.hrd.approval.approval_accept', ['get_detail' => $get_detail]);
    }
    public function approval_reject($id)
    {
        $stipe = request()->type;
        if ($stipe == 'LEAVE') {
            $qtype = "
                (
                    SELECT
                        a.leaveid as reqid,
                        a.eid,
                        c.empname,
                        b.msdesc mdesc,
                        a.startdt reqdt,
                        a.streq,
                        CONCAT( 'Mulai dari tanggal \n', a.startdt, ' s/d ', a.enddt, '\t\nSelama ', a.duration, ' hari, \t\n', a.reason ) smemo 
                    FROM
                        tr_leave a
                        INNER JOIN ms_master b ON b.msid = a.leavetype 
                        AND b.mstype = 'LEAVE'
                        INNER JOIN ms_employee c ON c.eid = a.eid 
                    WHERE
                        a.leaveid = '$id' 
                ) as aa
            ";
        } else {
            $qtype = "
                (
                    SELECT
                        a.leaveid reqid, 
                        a.eid, 
                        c.empname, 
                        b.msdesc mdesc,
                        date_format(a.startdt,'%Y-%m-%d') reqdt, 
                        a.streq,
                        CONCAT( 'Pada tanggal \n', a.startdt, ' dengan alasan , \t\n', a.reason ) smemo 
                    FROM
                        tr_leave a
                        LEFT JOIN ms_master b on a.leavetype = b.msid 
                        AND b.mstype = 'PRES'
                        LEFT JOIN ms_employee c on c.eid=a.eid 
                    WHERE
                        a.leaveid = '$id'
                ) as aa
            ";
        }
        $get_detail = DB::table(DB::raw($qtype))
            ->select(
                'aa.reqid',
                'aa.eid',
                'aa.empname',
                'aa.mdesc',
                'aa.reqdt',
                'aa.streq',
                'aa.smemo',
                'ab.msdesc as streqnm',
                'ad.msdesc as deptnm',
                'ae.msdesc as branchnm'
            )
            ->join('ms_master as ab', function ($join) {
                $join->on('ab.msid', '=', 'aa.streq');
                $join->on('ab.mstype', '=', DB::raw("'STREQ'"));
            })
            ->join('ms_employee as ac', 'ac.eid', '=', 'aa.eid')
            ->leftJoin('ms_master as ad', function ($join) {
                $join->on('ad.msid', '=', 'ac.dept');
                $join->on('ad.mstype', '=', DB::raw("'DEPT'"));
            })
            ->leftJoin('ms_master as ae', function ($join) {
                $join->on('ae.msid', '=', 'ac.branch');
                $join->on('ae.mstype', '=', DB::raw("'BRANCH'"));
            })->first();
        return view('content.hrd.approval.approval_reject', ['get_detail' => $get_detail]);
    }
    public function approval_act_accept(Request $request)
    {
        $id = $request->input('id');
        $userid = $request->input('userid');
        $solution = $request->input('solution');
        DB::beginTransaction();
        try {
            DB::table('tr_request')->where('requestid', $id)->update([
                'comment2' => $solution,
                'streq' => DB::raw("(SELECT CASE `level` WHEN 'sit' THEN 5 WHEN 'shr' THEN 3 WHEN 'sga' THEN 4 ELSE 2 END AS val FROM tbl_admin WHERE username = '$userid')"),
                'approveby' => $userid,
                'approvedt' => date('Y-m-d H:i:s'),
            ]);
            DB::table('tr_leave')->where('leaveid', $id)->update([
                'streq' => DB::raw("(SELECT CASE `level` WHEN 'sit' THEN 5 WHEN 'shr' THEN 3 WHEN 'sga' THEN 4 ELSE 2 END AS val FROM tbl_admin WHERE username = '$userid')"),
                'approveby' => $userid,
                'approvedt' => date('Y-m-d H:i:s'),
            ]);
            // DB::table('tr_request_log')->insert([
            //     'reqid' => $id,
            //     'streq' => DB::raw("(SELECT CASE `level` WHEN 'sit' THEN 5 WHEN 'shr' THEN 3 WHEN 'sga' THEN 4 ELSE 2 END AS val FROM tbl_admin WHERE username = '$userid')"),
            //     'editby' => $userid,
            //     'editdt' => date('Y-m-d H:i:s')
            // ]);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/approval')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function approval_act_reject(Request $request)
    {
        $id = $request->input('id');
        $userid = $request->input('userid');
        $solution = $request->input('solution');
        DB::beginTransaction();
        try {
            DB::table('tr_request')->where('requestid', $id)->update([
                'comment2' => $solution,
                'streq' => DB::raw("(SELECT CASE `level` WHEN 'sit' THEN 9 WHEN 'shr' THEN 7 WHEN 'sga' THEN 8 ELSE 6 END AS val FROM tbl_admin WHERE username = '$userid')"),
                'approveby' => $userid,
                'approvedt' => date('Y-m-d H:i:s'),
            ]);
            DB::table('tr_leave')->where('leaveid', $id)->update([
                'streq' => DB::raw("(SELECT CASE `level` WHEN 'sit' THEN 9 WHEN 'shr' THEN 7 WHEN 'sga' THEN 8 ELSE 6 END AS val FROM tbl_admin WHERE username = '$userid')"),
                'approveby' => $userid,
                'approvedt' => date('Y-m-d H:i:s'),
            ]);
            // DB::table('tr_request_log')->insert([
            //     'reqid' => $id,
            //     'streq' => DB::raw("(SELECT CASE `level` WHEN 'sit' THEN 9 WHEN 'shr' THEN 7 WHEN 'sga' THEN 8 ELSE 6 END AS val FROM tbl_admin WHERE username = '$userid')"),
            //     'editby' => $userid,
            //     'editdt' => date('Y-m-d H:i:s')
            // ]);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/approval')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function report()
    {
        if (session()->get('level') == 'emp') {
            $get_rep = DB::table('ms_report')->select('*')->where('cat', session()->get('level'))->get();
            $get_user = DB::table('ms_employee')->select('*')->where('eid', session()->get('eid'))->first();
            $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->where('msid', $get_user->dept)->get();
        } else {
            $get_rep = DB::table('ms_report')->select('*')->where('cat', 'shr')->get();
            $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'DEPT')->get();
        }
        $get_emp = DB::table('ms_employee')->select('*')->get();
        return view('content.hrd.report.report', ['get_rep' => $get_rep, 'get_dept' => $get_dept, 'get_emp' => $get_emp]);
    }
    public function report_print(Request $request)
    {
        $reptype = $request->input('reptype');
        $dept = $request->input('dept');
        $eid = $request->input('eid');
        $exdate = date('YmdHis');
        if (empty($reptype)) {
            echo "<script>alert('Jenis report tidak boleh kosong!');window.close()</script>";
        }

        $get_emp = DB::table('ms_employee')->select('*')->where('eid', $eid)->first();

        if ($reptype == "REP01") {
            $file_name = "pr01-karyawan-" . $exdate;
            $stitle = "Rekapitulasi Data Karyawan Total ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->where('a.dept', 'like', '%' . $dept . '%')->where('a.eid', 'like', '%' . $eid . '%')->get();
        }
        if ($reptype == "REP02") {
            $file_name = "pr02-karyawan-" . $exdate;
            $stitle = "Rekapitulasi Data Karyawan Aktif";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->where('a.dept', 'like', '%' . $dept . '%')->get();
        }
        if ($reptype == "REP03") {
            $file_name = "pr03-rekening-" . $exdate;
            $stitle = "Rekapitulasi Data Rekening Karyawan ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar, concat('\'',e.idno) norekening"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->leftJoin('ms_employee_id as e', function ($join) {
                    $join->on('e.eid', '=', 'a.eid');
                    $join->on('e.idtype', '=', DB::raw("'BANK'"));
                })
                ->where('a.dept', 'like', '%' . $dept . '%')->where('a.eid', 'like', '%' . $eid . '%')->whereNull('a.resigndt')->get();
        }
        if ($reptype == "REP04") {
            $file_name = "pr04-bpjskes-" . $exdate;
            $stitle = "Rekapitulasi Data BPJS Kesehatan ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar, concat('\'',e.idno) bpjskes"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->leftJoin('ms_employee_id as e', function ($join) {
                    $join->on('e.eid', '=', 'a.eid');
                    $join->on('e.idtype', '=', DB::raw("'BPJSKES'"));
                })
                ->where('a.dept', 'like', '%' . $dept . '%')->where('a.eid', 'like', '%' . $eid . '%')->whereNull('a.resigndt')->get();
        }
        if ($reptype == "REP05") {
            $file_name = "pr05-bpjstk-" . $exdate;
            $stitle = "Rekapitulasi Data BPJS Tenaga Kerja ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar, concat('\'',e.idno) bpjstk"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->leftJoin('ms_employee_id as e', function ($join) {
                    $join->on('e.eid', '=', 'a.eid');
                    $join->on('e.idtype', '=', DB::raw("'BPJSTK'"));
                })
                ->where('a.dept', 'like', '%' . $dept . '%')->where('a.eid', 'like', '%' . $eid . '%')->whereNull('a.resigndt')->get();
        }
        if ($reptype == "REP06") {
            $file_name = "pr06-npwp-" . $exdate;
            $stitle = "Rekapitulasi Data NPWP ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar, concat('\'',e.idno) npwp"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->leftJoin('ms_employee_id as e', function ($join) {
                    $join->on('e.eid', '=', 'a.eid');
                    $join->on('e.idtype', '=', DB::raw("'NPWP'"));
                })
                ->where('a.dept', 'like', '%' . $dept . '%')->where('a.eid', 'like', '%' . $eid . '%')->whereNull('a.resigndt')->get();
        }
        if ($reptype == "REP07") {
            $file_name = "pr07-pres-" . $exdate;
            $stitle = "Rekapitulasi Kehadiran ";
            $get_report = DB::table(DB::raw("(select left(sid,6) swday,sum(wdstatus) stotalwd from ms_workday group by left(sid,6)) as aa"))
                ->select(DB::raw("concat('\'',ab.eid) eid,ae.empname,af.msdesc department,ag.msdesc branch,aa.swday smonth,
            aa.stotalwd stdworkdays,ab.stotemp workdays,ac.stotleave totalleave,aa.stotalwd*8 stdworkhours,shour workhours,totallate"))
                ->leftJoin(
                    DB::raw("(select eid,left(sid,6) swday,count(sid) stotemp,sum(slate) totallate  from tmp_presency group by  left(sid,6),eid) as ab"),
                    'aa.swday',
                    '=',
                    'ab.swday'
                )
                ->leftJoin(DB::raw("(select eid,left(sid,6) swday,count(sid) stotleave  from tr_leave group by  left(sid,6),eid ) as ac"), function ($join) {
                    $join->on('aa.swday', '=', 'ac.swday');
                    $join->on('ab.eid', '=', 'ac.eid');
                })
                ->leftJoin(DB::raw("(select  a.eid,left(a.sid,6) swday,round(sum(substr(timediff(a.stimeout,a.stimein),1,2))+sum(substr(timediff(a.stimeout,a.stimein),4,2))/60,0) shour
                from tmp_presency a  group by a.eid,left(a.sid,6)) as ad"), function ($join) {
                    $join->on('ad.swday', '=', 'ab.swday');
                    $join->on('ab.eid', '=', 'ad.eid');
                })
                ->leftJoin('ms_employee as ae', 'ae.eid', '=', 'ab.eid')
                ->leftJoin('ms_master as af', function ($join) {
                    $join->on('af.msid', '=', 'ae.dept');
                    $join->on('af.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_master as ag', function ($join) {
                    $join->on('ag.msid', '=', 'ae.branch');
                    $join->on('ag.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->where('ae.dept', 'like', '%' . $dept . '%')->where('ae.eid', 'like', '%' . $eid . '%')
                ->whereRaw("aa.swday <= REPLACE(now(),'-','')")->get();
        }
        if ($reptype == "REP08") {
            $file_name = "pr08-listEmail-" . $exdate;
            $stitle = "Rekapitulasi Email karayawan ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.sex jnskelamin, a.dob tgllahir, a.pob tmplahir,
            a.religion agama, a.empstat stat, b.msdesc cabang, c.msdesc bagian, d.empname atasan,a.email, a.joindt tglmasuk,a.resigndt tglkeluar"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->where('a.dept', 'like', '%' . $dept . '%')->where('a.eid', 'like', '%' . $eid . '%')->whereNull('a.resigndt')->get();
        }
        if ($reptype == "REP09") {
            $file_name = "pr03-listcuti-" . $exdate;
            $stitle = "Rekapitulasi Cuti karayawan ";
            $get_report = DB::table('ms_employee as a')->select(DB::raw("concat('\'',a.eid) nip,
            a.empname nama, a.grade golongan, a.title jabatan, a.joindt tglmasuk, a.empstat stat,
            b.msdesc cabang,c.msdesc bagian,d.empname atasan,a.email, concat('\'',e.leaveid) leaveid ,f.msdesc jenis,
            e.startdt,e.enddt,e.duration,e.reason,e.approveby,e.approvedt, e.parentid"))
                ->leftJoin('ms_master as b', function ($join) {
                    $join->on('a.branch', '=', 'b.msid');
                    $join->on('b.mstype', '=', DB::raw("'BRANCH'"));
                })
                ->leftJoin('ms_master as c', function ($join) {
                    $join->on('a.dept', '=', 'c.msid');
                    $join->on('c.mstype', '=', DB::raw("'DEPT'"));
                })
                ->leftJoin('ms_employee as d', 'd.eid', '=', 'a.parentid')
                ->leftJoin('tr_leave as e', 'e.eid', '=', 'a.eid')
                ->leftJoin('ms_master as f', function ($join) {
                    $join->on('e.leavetype', '=', 'f.msid');
                    $join->on('f.mstype', '=', DB::raw("'leave'"));
                })->where('a.eid', 'like', '%' . $eid . '%')->whereRaw("(e.leavetype not in ('ear','lat'))")->get();
        }
        $kolom = array_keys(get_object_vars($get_report->first()));
        $baris = $get_report->map(fn($item) => (array) $item)->toArray();
        return view('content.hrd.report.report_print', ['get_emp' => $get_emp, 'file_name' => $file_name, 'stitle' => $stitle, 'baris' => $baris, 'kolom' => $kolom]);
    }
}
