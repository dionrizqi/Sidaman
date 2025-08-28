<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function act_login(Request $request)
    {
        // Validasi data yang diterima dari formulir login
        $request->validate([
            'user' => 'required',
            'pass' => 'required',
        ]);

        $user = DB::table('tbl_admin as a')
        ->select(
            'a.id_admin',
            'a.id_peg',
            'a.username',
            'a.password',
            'a.level',
            'a.eid',
            'a.is_active',
            'b.empname',
            'b.eid as beid',
            'b.dob',
            'b.pob',
            'b.sex',
            'b.joindt',
            'b.email',
            'b.titleid',
            't.msdesc as titledesc',
            'b.dept'
        )
        ->leftJoin('ms_employee as b', 'a.id_peg', '=', 'b.eid')
        ->leftJoin('ms_master as t', function ($join) {
                    $join->on('t.msid', '=', 'b.titleid');
                    $join->on('t.mstype', '=', DB::raw("'TITLEID'"));
                })
        ->whereIn("a.is_active", [1])
        ->where('a.username', $request->input('user'))
        ->where('a.password', MD5($request->input('pass')))
        ->first();

        if ($user) {
            Auth::loginUsingId($user->id_admin);
            session([
                'id_admin' => $user->id_admin,
                'id_peg' => $user->id_peg,
                'username' => $user->username,
                'level' => $user->level,
                'eid' => $user->eid,
                'is_active' => $user->is_active,
                'empname' => $user->empname,
                'beid' => $user->beid,
                'titleid' => $user->titleid,
                'titledesc' => $user->titledesc,
            ]);
            DB::table('log_temp')->insert(
                [
                    'username' => $user->username,
                    'tgl_temp' => date('Y-m-d H:i:s'),
                    'ipaddress' => $request->ip()
                ]
            );
            if($user->level == 'emp'){
                return redirect()->intended('/user');                
            }else{
                return redirect()->intended('/dashboard');
            }
        } else {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }

        // Jika login gagal, kembalikan ke halaman login dengan pesan kesalahan
        return redirect()->back()->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        Auth::logout();
        session()->forget('user_data');
        return redirect('/');
    }
}
