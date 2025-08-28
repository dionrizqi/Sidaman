<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MasterController extends Controller
{
    public function master()
    {
        $get_type = DB::table('ms_master')->select('mstype')->distinct()->get();
        $get_all = DB::table('ms_master')->select('*')->get();
        return view('content.master.master', ['get_all' => $get_all, 'get_type' => $get_type]);
    }
    public function master_add(Request $request)
    {
        $msid = $request->input('msid');
        $msdesc = $request->input('msdesc');
        $mstype = $request->input('mstype');
        $insert_data = [
            'msid' => $msid,
            'msdesc' => $msdesc,
            'mstype' => $mstype
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_master')->updateOrInsert(['msid' => $msid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/master')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function master_delete($id)
    {
        DB::table('ms_master')->where('msid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function parent()
    {
        $get_div = DB::table('ms_master')->select('*')->where('mstype', 'div')->get();
        $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'dept')->get();
        $get_emp = DB::table('ms_employee')->select('*')->get();

        $get_all = DB::table('ms_parentid as a')->select('a.id', 'a.div as divname', 'a.div', 'a.dept', 'a.eid', 'b.msdesc as deptname', 'c.empname')
            ->leftJoin('ms_master as b', function ($join) {
                $join->on('a.dept', '=', 'b.msid');
                $join->on('b.mstype', '=', DB::raw("'DEPT'"));
            })
            ->leftJoin('ms_master as d', function ($join) {
                $join->on('a.div', '=', 'd.msid');
                $join->on('d.mstype', '=', DB::raw("'DIV'"));
            })
            ->leftJoin('ms_employee as c', 'c.eid', '=', 'a.eid')->get();
        return view('content.master.parent', ['get_div' => $get_div, 'get_dept' => $get_dept, 'get_emp' => $get_emp, 'get_all' => $get_all]);
    }
    public function parent_add(Request $request)
    {
        $div = $request->input('div');
        $dept = $request->input('dept');
        $eid = $request->input('eid');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'div' => $div,
            'dept' => $dept,
            'eid' => $eid,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d h:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_parentid')->updateOrInsert(['id' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/parent')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function parent_delete($id)
    {
        DB::table('ms_parentid')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function item()
    {
        $get_cat = DB::table('ms_master')->select('*')->where('mstype', 'catitem')->get();
        $get_all = DB::table('ms_item')->select('*')->get();
        return view('content.master.item', ['get_all' => $get_all, 'get_cat' => $get_cat]);
    }
    public function item_add(Request $request)
    {
        $itemid = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'itemid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'itemid')->increment('lastno', 1);

        $nourut = $itemid->seqno;
        $category = $request->input('category');
        $itemname = $request->input('itemname');
        $uniqid = $request->input('uniqid');
        $insert_data = [
            'category' => $category,
            'itemname' => $itemname,
            'itemid' => $nourut,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d h:i:s')
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_item')->updateOrInsert(['itemid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/item')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function item_delete($id)
    {
        DB::table('ms_item')->where('itemid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    public function asset()
    {
        $get_curr = DB::table('ms_master')->select('*')->where('mstype', 'curr')->get();
        $get_loc = DB::table('ms_master')->select('*')->where('mstype', 'asloc')->get();
        $get_dept = DB::table('ms_master')->select('*')->where('mstype', 'dept')->get();
        $get_emp = DB::table('ms_employee')->select('*')->get();
        $get_item = DB::table('ms_item')->select('*')->get();

        $get_all = DB::table('tr_asset as a')->select('a.*', 'b.itemname')
        ->leftJoin('ms_item as b', 'b.itemid', '=', 'a.itemid')->get();

        return view('content.master.asset', ['get_item' => $get_item, 'get_curr' => $get_curr, 'get_loc' => $get_loc, 'get_dept' => $get_dept, 'get_emp' => $get_emp, 'get_all' => $get_all]);
    }
    public function asset_add(Request $request){
        $assetid = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'assetid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'assetid')->increment('lastno', 1);
        
        $nourut = $assetid->seqno;
        $itemid = $request->input('itemid');
        $assetdesc = $request->input('assetdesc');
        $tglklaim = $request->input('tglklaim');
        $assetregid = $request->input('assetregid');
        $serialno = $request->input('serialno');
        $assetinfo1 = $request->input('assetinfo1');
        $assetinfo2 = $request->input('assetinfo2');
        $assetinfo3 = $request->input('assetinfo3');
        $cur = $request->input('cur');
        $price = $request->input('price');
        $qty = $request->input('qty');
        $location = $request->input('location');
        $dept = $request->input('dept');
        $eid = $request->input('eid');

        $uniqid = $request->input('uniqid');
        $insert_data = [
            'assetid' => $nourut,
            'itemid' => $itemid,
            'assetdesc' => $assetdesc,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d h:i:s'),
            'registerno' => $assetregid,
            'registerdt' => date("Y-m-d", strtotime($tglklaim)),
            'qty' => $qty,
            'eid' => $eid,
            'serialno' => $serialno,
            'assetinfo1' => $assetinfo1,
            'assetinfo2' => $assetinfo2,
            'assetinfo3' => $assetinfo3,
            'curr' => $cur,
            'price' => $price,
            'location' => $location,
            'deptid' => $dept,
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_asset')->updateOrInsert(['assetid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/asset')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }

    }
    public function asset_delete($id)
    {
        DB::table('tr_asset')->where('assetid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }

    public function company()
    {
        $get_loc = DB::table('ms_master')->select('*')->where('mstype', 'asloc')->get();
        $get_all = DB::table('ms_company')->select('*')->get();
        return view('content.master.company', ['get_all' => $get_all, 'get_loc' => $get_loc]);
    }
    public function company_add(Request $request){
        $companyid = DB::table('tbl_lastno_form as a')->select(DB::raw("concat(a.prevno,right(concat(a.formseqno,b.lastno),a.formseqlen)) as seqno"))
            ->leftJoin('tbl_lastno_trans as b', 'b.trxid', '=', 'a.trxid')->where('a.trxid', 'compid')->first();
        $update_trans_no = DB::table('tbl_lastno_trans')->where('trxid', 'compid')->increment('lastno', 1);
        $nourut = $companyid->seqno;

        $uniqid = $request->input('uniqid');
        $comp_name = $request->input('comp_name');
        $address = $request->input('address');
        $city = $request->input('city');
        $phone = $request->input('phone');
        $fax = $request->input('fax');
        $email = $request->input('email');
        $pic = $request->input('pic');
        $category = $request->input('category');
        $insert_data = [
            'companyid' => $nourut,
            'comp_name'=> $comp_name,
            'address'=> $address,
            'city'=> $city,
            'phone'=> $phone,
            'fax'=> $fax,
            'email'=> $email,
            'pic'=> $pic,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d h:i:s'),
        ];
        DB::beginTransaction();
        try {
            DB::table('ms_company')->updateOrInsert(['companyid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/company')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }

    }
    public function company_delete($id)
    {
        DB::table('ms_company')->where('companyid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
    
    public function notif()
    {
        $get_emp = DB::table('ms_employee')->select('*')->get();
        $get_all = DB::table('tr_notif as a')->select('a.eid','a.notifid','a.subject','a.startdt','a.enddt','b.empname','a.status', DB::raw("LEFT(a.detail,50) as detail"))
        ->leftJoin('ms_employee as b', 'a.eid', '=', 'b.eid')->get();
        return view('content.master.notif', ['get_all' => $get_all, 'get_emp' => $get_emp]);
    }
    public function notif_add(Request $request){
        $uniqid = $request->input('uniqid');
        $eid = $request->input('eid');
        $subj = $request->input('subj');
        $detl = $request->input('detl');
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $insert_data = [
            'notifid' => date('YmdHis'),
            'subject' => $subj,
            'detail' => $detl,
            'createby' => session()->get('username'),
            'createdt' => date('Y-m-d h:i:s'),
            'startdt' => date("Y-m-d", strtotime($startdate)),
            'enddt' => date("Y-m-d", strtotime($enddate)),
            'eid' => $eid,
            'status' => 0
        ];
        DB::beginTransaction();
        try {
            DB::table('tr_notif')->updateOrInsert(['notifid' => $uniqid], $insert_data);
            DB::commit();
            // Sweet Alert redirect
            return redirect('/dashboard/notif')->with('success', 'Success');
        } catch (\Exception $e) {
            DB::rollback();
            // Sweet Alert error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function notif_delete($id)
    {
        DB::table('tr_notif')->where('notifid', $id)->delete();
        return redirect()->back()->with('success', 'Data deleted successfully.');
    }
}
