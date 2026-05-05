<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class AdminCouponController extends Controller
{
    public function getList()
    {
        $coupons = Coupon::orderBy('id', 'DESC')->get();
        return view('admin.coupon.list', compact('coupons'));
    }

    public function getAdd()
    {
        return view('admin.coupon.add');
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required',
            'value' => 'required|numeric',
            'expires_at' => 'required'
        ], [
            'code.unique' => 'Mã giảm giá này đã tồn tại'
        ]);

        $coupon = new Coupon();
        $coupon->code = strtoupper($request->code);
        $coupon->type = $request->type;
        $coupon->value = $request->value;
        $coupon->expires_at = $request->expires_at;
        $coupon->save();

        return redirect()->route('admin.coupon.list')->with('thongbao', 'Thêm mã giảm giá thành công');
    }

    public function getDelete($id)
    {
        $coupon = Coupon::find($id);
        if ($coupon) {
            $coupon->delete();
        }
        return redirect()->route('admin.coupon.list')->with('thongbao', 'Xóa mã giảm giá thành công');
    }
}
