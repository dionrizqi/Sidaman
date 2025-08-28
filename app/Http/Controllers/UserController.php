<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function dashboard()
    {
        $get_dashboard = DB::table('tr_dashboard')->select(
            'eid',
            'syear',
            'tleave',
            'tabsency',
            'tpresency',
            'tavailable',
            'createdt',
            'createby',
            'editdt',
            'editby'
        )
            ->where('eid', session()->get('eid'))
            ->where('syear', date('Y'))->first();
        return view('content.user.dashboard', ['get_dashboard' => $get_dashboard]);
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
    public function slip()
    {
        return view('content.user.slip');
    }
    public function tam()
    {
        $get_tam = DB::table('ms_employee')->select('*')->where('parentid', session()->get('eid'))->orWhere('eid', session()->get('eid'))->first();

        return view('content.user.tam', ['get_tam' => $get_tam]);
    }
    public function sppd()
    {
        $get_all = DB::table('tr_request as a')->select('a.*', 'b.msdesc as subjectnm', 'c.msdesc as statreq')
            ->leftJoin('ms_master as b', function ($join) {
                $join->on('a.subjectid', '=', 'b.msid');
                $join->on('b.mstype', '=', DB::raw("'subject'"));
            })
            ->leftJoin('ms_master as c', function ($join) {
                $join->on('a.streq', '=', 'c.msid');
                $join->on('c.mstype', '=', DB::raw("'streq'"));
            })
            ->where('a.streq', 1)->where('a.subjectid', 'SPPD')->where('a.eid', session()->get('eid'))
            ->get();
        $get_type = DB::table('ms_master')->select('*')->where('mstype', 'transport')->get();
        return view('content.user.sppd', ['get_type' => $get_type, 'get_all' => $get_all]);
    }
    public function sppd_add(Request $request)
    {
        $leave_id = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'reqid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'reqid')->increment('lastno', 1);
        $nourut = $leave_id->seqno;

        $destination = $request->input('destination');
        $startdt = $request->input('startdt');
        $enddt = $request->input('enddt');
        $transport = $request->input('transport');
        $duration = $request->input('duration');
        $cost = $request->input('cost');
        $reason = $request->input('reason');
        $remarkuser = $request->input('remarkuser');
        $empname = $request->input('empname');
        $eid = $request->input('eid');
        $userid = $request->input('userid');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'requestid' => $nourut,
            'subjectid' => 'SPPD',
            'remarkuser' => $remarkuser,
            'deptto' => 'GA',
            'dor' => date('Y-m-d H:i:s'),
            'streq' => '1',
            'eid' => $eid,
            'empname' => $empname,
            'parentid' => $eid,
            'parentname' => $empname,
            'ufield1' => $destination,
            'reason' => $reason,
            'startdt' => date("Y-m-d", strtotime($startdt)),
            'enddt' => date("Y-m-d", strtotime($enddt)),
            'duration' => $duration,
            'cost' => $cost,
            'ufield2' => $transport,
            'createby' => $eid,
            'createdt' => date('Y-m-d H:i:s'),
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_request')->updateOrInsert(['requestid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/user/sppd')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function sppd_delete($id)
    {
        DB::table('tr_request')->where('requestid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function car()
    {
        $get_all = DB::table('tr_request as a')->select('a.*', 'b.msdesc as subjectnm', 'c.msdesc as statreq')
            ->leftJoin('ms_master as b', function ($join) {
                $join->on('a.subjectid', '=', 'b.msid');
                $join->on('b.mstype', '=', DB::raw("'subject'"));
            })
            ->leftJoin('ms_master as c', function ($join) {
                $join->on('a.streq', '=', 'c.msid');
                $join->on('c.mstype', '=', DB::raw("'streq'"));
            })
            ->where('a.streq', 1)->where('a.subjectid', 'POOL')->where('a.eid', session()->get('eid'))
            ->get();
        return view('content.user.car', ['get_all' => $get_all]);
    }
    public function car_add(Request $request)
    {
        $leave_id = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'reqid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'reqid')->increment('lastno', 1);
        $nourut = $leave_id->seqno;

        $destination = $request->input('destination');
        $startdt = $request->input('startdt');
        $enddt = $request->input('enddt');
        $reason = $request->input('reason');
        $remarkuser = $request->input('remarkuser');
        $empname = $request->input('empname');
        $eid = $request->input('eid');
        $userid = $request->input('userid');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'requestid' => $nourut,
            'subjectid' => 'POOL',
            'remarkuser' => $remarkuser,
            'deptto' => 'GA',
            'dor' => date('Y-m-d H:i:s'),
            'streq' => '1',
            'eid' => $eid,
            'empname' => $empname,
            'parentid' => $eid,
            'parentname' => $empname,
            'ufield1' => $destination,
            'reason' => $reason,
            'startdt' => date("Y-m-d", strtotime($startdt)),
            'enddt' => date("Y-m-d", strtotime($enddt)),
            'createby' => $eid,
            'createdt' => date('Y-m-d H:i:s'),
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_request')->updateOrInsert(['requestid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/user/car')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function car_delete($id)
    {
        DB::table('tr_request')->where('requestid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function purchase()
    {
        $get_all = DB::table('tr_request as a')->select('a.*', 'b.msdesc as subjectnm', 'c.msdesc as statreq')
            ->leftJoin('ms_master as b', function ($join) {
                $join->on('a.ufield2', '=', 'b.msid');
                $join->on('b.mstype', '=', DB::raw("'PURCH'"));
            })
            ->leftJoin('ms_master as c', function ($join) {
                $join->on('a.streq', '=', 'c.msid');
                $join->on('c.mstype', '=', DB::raw("'streq'"));
            })
            ->where('a.streq', 1)->where('a.subjectid', 'PURCH')->where('a.eid', session()->get('eid'))
            ->get();
        $get_type = DB::table('ms_master')->select('*')->where('mstype', 'purch')->get();
        return view('content.user.purchase', ['get_type' => $get_type, 'get_all' => $get_all]);
    }
    public function purchase_add(Request $request)
    {
        $leave_id = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'reqid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'reqid')->increment('lastno', 1);
        $nourut = $leave_id->seqno;

        $purctype = $request->input('purctype');
        $startdt = $request->input('startdt');
        $cost = $request->input('cost');
        $reason = $request->input('reason');
        $remarkuser = $request->input('remarkuser');
        $empname = $request->input('empname');
        $eid = $request->input('eid');
        $userid = $request->input('userid');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'requestid' => $nourut,
            'subjectid' => 'PURCH',
            'remarkuser' => $remarkuser,
            'deptto' => 'GA',
            'dor' => date('Y-m-d H:i:s'),
            'streq' => '1',
            'eid' => $eid,
            'empname' => $empname,
            'parentid' => $eid,
            'parentname' => $empname,
            'ufield1' => $reason,
            'reason' => $reason,
            'cost' => $cost,
            'ufield2' => $purctype,
            'startdt' => date("Y-m-d", strtotime($startdt)),
            'createby' => $eid,
            'createdt' => date('Y-m-d H:i:s'),
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_request')->updateOrInsert(['requestid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/user/purchase')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function purchase_delete($id)
    {
        DB::table('tr_request')->where('requestid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function help()
    {
        $get_all = DB::table('ms_help')->select('*')->get();
        return view('content.user.help', ['get_all' => $get_all]);
    }
    public function comment()
    {
        $get_all = DB::table('tr_comment')->select(DB::raw("concat(commentdesc,' (By ',createby,' - ' ,createdt,' )')  scomment"))->where('eid', session()->get('eid'))->get();
        return view('content.user.comment', ['get_all' => $get_all]);
    }
    public function comment_add(Request $request)
    {
        $eid = $request->input('eid');
        $commentdesc = $request->input('commentdesc');
        $userid = $request->input('userid');
        $insert_data = [
            'eid' => $eid,
            'commentdesc' => $commentdesc,
            'createby' => $userid,
            'createdt' => date('Y-m-d H:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_comment')->insert($insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/user/comment')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function approval()
    {
        return view('content.user.approval');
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
            INNER JOIN ms_employee c on c.eid=a.eid where a.leavetype!='ABS' 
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
            })->get();
        return DataTables::of($approval)
            ->addIndexColumn()
            ->make(true);
    }
}
