<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\BillDetail;

class AdminBillController extends Controller
{
    public function getList()
    {
        $bills = Bill::join('users', 'bills.id_customer', '=', 'users.id')
            ->select('bills.*', 'users.full_name', 'users.email', 'users.phone')
            ->orderBy('bills.id', 'DESC')->get();
        return view('admin.bill.list', compact('bills'));
    }

    public function getDetail($id)
    {
        $bill = Bill::join('users', 'bills.id_customer', '=', 'users.id')
            ->select('bills.*', 'users.full_name', 'users.email', 'users.phone', 'users.address')
            ->where('bills.id', $id)
            ->first();
        if(!$bill) return redirect()->route('admin.bill.list');

        $details = BillDetail::join('products', 'bill_detail.id_product', '=', 'products.id')
            ->select('bill_detail.*', 'products.name as product_name', 'products.image')
            ->where('id_bill', $id)
            ->get();
            
        return view('admin.bill.detail', compact('bill', 'details'));
    }

    public function getDelete($id)
    {
        $bill = Bill::find($id);
        if($bill) {
            BillDetail::where('id_bill', $id)->delete();
            $bill->delete();
        }
        return redirect()->route('admin.bill.list')->with('thongbao', 'Xóa đơn hàng thành công');
    }
}
