<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Product;
use App\Models\Customer;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Chỉ đơn hàng 'completed' mới được tính vào doanh thu theo yêu cầu khách hàng
        $totalRevenue = Bill::where('status', 'completed')->sum('total');
        $productCount = Product::count();
        
        $newOrdersCount = Bill::where('status', 'new')->count();
        $processingOrdersCount = Bill::where('status', 'processing')->count();
        $shippingOrdersCount = Bill::where('status', 'shipping')->count();
        $completedOrdersCount = Bill::where('status', 'completed')->count();

        // 2. Lấy danh sách 5 đơn hàng mới nhất cho mỗi mục để hiển thị riêng biệt
        $newOrdersList = Bill::where('status', 'new')->orderBy('id', 'desc')->take(5)->get();
        $processingOrdersList = Bill::where('status', 'processing')->orderBy('id', 'desc')->take(5)->get();
        $shippingOrdersList = Bill::where('status', 'shipping')->orderBy('id', 'desc')->take(5)->get();
        $completedOrdersList = Bill::where('status', 'completed')->orderBy('id', 'desc')->take(5)->get();

        $totalOrders = Bill::count();
        $totalCustomers = Customer::count();

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'productCount', 
            'newOrdersCount', 
            'processingOrdersCount',
            'shippingOrdersCount', 
            'completedOrdersCount',
            'newOrdersList',
            'processingOrdersList',
            'shippingOrdersList',
            'completedOrdersList',
            'totalOrders',
            'totalCustomers'
        ));
    }
}
