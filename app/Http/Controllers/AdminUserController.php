<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function getList()
    {
        $users = User::orderBy('id', 'DESC')->get();
        return view('admin.user.list', compact('users'));
    }

    public function getAdd()
    {
        return view('admin.user.add');
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'level' => 'required'
        ]);

        $user = new User();
        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->level = $request->level;
        $user->save();
        return redirect()->route('admin.user.list')->with('thongbao', 'Thêm thành công');
    }

    public function getEdit($id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required',
            'level' => 'required'
        ]);

        $user = User::find($id);
        $user->full_name = $request->full_name;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->level = $request->level;
        $user->save();
        return redirect()->route('admin.user.list')->with('thongbao', 'Sửa thành công');
    }

    public function getDelete($id)
    {
        $user = User::find($id);
        if($user) $user->delete();
        return redirect()->route('admin.user.list')->with('thongbao', 'Xóa thành công');
    }
}
