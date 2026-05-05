<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

class AdminBillController extends Controller
{
    public function getList(Request $request)
    {
        $status = $request->input('status');
        $query = Bill::join('customer', 'bills.id_customer', '=', 'customer.id')
            ->leftJoin('order_reviews', 'bills.id', '=', 'order_reviews.id_bill')
            ->select(
                'bills.id', 'bills.date_order', 'bills.total', 'bills.payment', 'bills.note', 'bills.status',
                'customer.name as full_name', 'customer.email', 'customer.phone_number as phone',
                \Illuminate\Support\Facades\DB::raw('COUNT(order_reviews.id) as has_review')
            )
            ->groupBy(
                'bills.id', 'bills.date_order', 'bills.total', 'bills.payment', 'bills.note', 'bills.status',
                'customer.name', 'customer.email', 'customer.phone_number'
            );

        if ($status) {
            if ($status == 'preparing') {
                $query->whereIn('bills.status', ['new', 'processing']);
            } else {
                $query->where('bills.status', $status);
            }
        }

        $bills = $query->orderBy('bills.id', 'DESC')->get();
        return view('admin.bill.list', compact('bills', 'status'));
    }

    public function getProcess()
    {
        $bills = Bill::join('customer', 'bills.id_customer', '=', 'customer.id')
            ->whereIn('bills.status', ['new', 'processing'])
            ->select('bills.*', 'customer.name as full_name', 'customer.phone_number as phone')
            ->orderBy('bills.id', 'ASC')->get();
        return view('admin.bill.process', compact('bills'));
    }

    public function getDetail($id)
    {
        $bill = Bill::join('customer', 'bills.id_customer', '=', 'customer.id')
            ->select('bills.*', 'customer.name as full_name', 'customer.email', 'customer.phone_number as phone', 'customer.address')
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

    public function postUpdateStatus(Request $request, $id)
    {
        $bill = Bill::with('customer')->find($id);
        if($bill) {
            $oldStatus = $bill->status;
            $bill->status = $request->status;
            $bill->save();

            // Send status update email
            $statusNames = [
                'new' => 'Mới',
                'processing' => 'Đang xử lý',
                'shipping' => 'Đang giao hàng',
                'completed' => 'Đã hoàn thành',
                'canceled' => 'Đã hủy'
            ];
            
            $newStatusName = $statusNames[$request->status] ?? $request->status;

            $sentData = [
                'subject' => 'Cập nhật trạng thái đơn hàng #' . $bill->id,
                'title' => 'Trạng thái đơn hàng của bạn đã thay đổi',
                'body' => 'Đơn hàng #' . $bill->id . ' của bạn hiện đang ở trạng thái: ' . $newStatusName,
            ];

            if ($bill->customer && $bill->customer->email) {
                Mail::to($bill->customer->email)->send(new SendMail($sentData));
            }

            return redirect()->back()->with('thongbao', 'Cập nhật trạng thái thành công và đã gửi email cho khách hàng');
        }
        return redirect()->back()->with('error', 'Không tìm thấy đơn hàng');
    }

    public function getContactList()
    {
        $contacts = Contact::orderBy('id', 'DESC')->get();
        return view('admin.contact.list', compact('contacts'));
    }

    public function getContactDetail($id)
    {
        $contact = Contact::find($id);
        if(!$contact) return redirect()->route('admin.contact.list');
        return view('admin.contact.detail', compact('contact'));
    }

    public function postContactReply(Request $request, $id)
    {
        $contact = Contact::find($id);
        if($contact) {
            $contact->reply = $request->reply;
            $contact->status = 'responded';
            $contact->save();

            // Send reply email
            $sentData = [
                'subject' => 'Phản hồi từ shop cho tin nhắn của bạn',
                'title' => 'Cảm ơn bạn đã liên hệ!',
                'body' => "Chúng tôi đã nhận được tin nhắn của bạn: \n\n\"{$contact->message}\"\n\nPhản hồi của chúng tôi:\n\n{$request->reply}"
            ];

            Mail::to($contact->email)->send(new SendMail($sentData));

            return redirect()->route('admin.contact.list')->with('thongbao', 'Phản hồi thành công và đã gửi email cho khách');
        }
        return redirect()->back()->with('error', 'Không tìm thấy liên hệ');
    }

    public function getContactDelete($id)
    {
        $contact = Contact::find($id);
        if($contact) {
            $contact->delete();
        }
        return redirect()->route('admin.contact.list')->with('thongbao', 'Xóa liên hệ thành công');
    }
}
