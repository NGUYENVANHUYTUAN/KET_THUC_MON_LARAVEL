<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PageController extends Controller
{
    //hàm trả về trang chủ
    public function getIndex(){
        $slides = Slide::all();  //trả về kiểu dữ liệu Collection, Illuminate\Database\Eloquent\Collection

        //lấy về sản phẩm mới hiển thị ra trang chủ
        $new_products = Product::where('new', 1)->paginate(8);   //trả về kiểu dữ liệu Collection, Illuminate\Database\Eloquent\Collection

        //lấy về sản phẩm đề nghị hiển thị ra trang chủ
        $top_products = Product::where('promotion_price', '<>', 0)->paginate(8);   //trả về kiểu dữ liệu Collection, Illuminate\Database\Eloquent\Collection

        //lấy về sản phẩm khuyến mãi hiển thị ra trang chủ
        $promotion_products = Product::where('promotion_price', '<>', 0)->paginate(4);
       
        return view('banhang.index', compact('slides', 'new_products', 'top_products', 'promotion_products'));
    }

    //hàm trả về chi tiết sản phẩm trong PageController
    public function getChiTiet($sanpham_id){
        $sanpham = Product::find($sanpham_id);
        $sp_cungloai = Product::where('id_type', $sanpham->id_type)->where('id', '<>', $sanpham_id)->paginate(3);
        $sp_moi = Product::where('new', 1)->take(4)->get();
        return view('banhang.product_detail', compact('sanpham', 'sp_cungloai', 'sp_moi'));
    }

    //thêm 1 sản phẩm có id cụ thể vào model cart rồi lưu dữ liệu của model cart vào 1 session có tên cart (session được truy cập bằng thực thể Request)
    public function addToCart(Request $request, $id){
        $product = Product::find($id);
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->add($product, $id);
        $request->session()->put('cart', $cart);
        return redirect()->back();
    }

    public function getProductType($type)
    {
        $sp_theoloai = Product::where('id_type', $type)->get();
        $sp_khac = Product::where('id_type', '<>', $type)->paginate(3);
        $loai = \App\Models\TypeProduct::all();
        $loai_sanpham = \App\Models\TypeProduct::where('id', $type)->first();
        return view('banhang.product_type', compact('sp_theoloai', 'sp_khac', 'loai', 'loai_sanpham'));
    }

    public function getProductDetail()
    {
        return view('banhang.product_detail');
    }

    public function getContact()
    {
        return view('banhang.contacts');
    }

    public function getAbout()
    {
        $news = \App\Models\News::all();
        $count_product = \App\Models\Product::count();
        $count_customer = \App\Models\Customer::count();
        $count_bill = \App\Models\Bill::count();
        return view('banhang.about', compact('news', 'count_product', 'count_customer', 'count_bill'));
    }

    public function getShoppingCart()
    {
        return view('banhang.shopping_cart');
    }

    public function delCartItem($id){
        $oldCart=Session::has('cart')?Session::get('cart'):null;
        $cart=new Cart($oldCart);
        $cart->removeItem($id);
        if(count($cart->items)>0){
            Session::put('cart',$cart);
        }else{
            Session::forget('cart');
        }
        return redirect()->back();
    }

    public function getCheckout()
    {
        return view('banhang.checkout');
    }

    public function postCheckout(Request $request){
        $cart=Session::get('cart');
        $customer=new \App\Models\Customer();
        $customer->name=$request->input('name');
        $customer->gender=$request->input('gender');
        $customer->email=$request->input('email');
        $customer->address=$request->input('address');
        $customer->phone_number=$request->input('phone_number');
        $customer->note=$request->input('notes');
        $customer->save();

        $bill=new \App\Models\Bill();
        $bill->id_customer=$customer->id;
        $bill->date_order=date('Y-m-d');
        $bill->total=$cart->totalPrice;
        $bill->payment=$request->input('payment_method');
        $bill->note=$request->input('notes');
        $bill->save();

        foreach($cart->items as $key=>$value)
        {
            $bill_detail=new \App\Models\BillDetail();
            $bill_detail->id_bill=$bill->id;
            $bill_detail->id_product=$key;
            $bill_detail->quantity=$value['qty'];
            $bill_detail->unit_price=$value['price']/$value['qty'];
            $bill_detail->save();
        }
        Session::forget('cart');
        return redirect()->back()->with('success','Đặt hàng thành công');
    }

    public function get404()
    {
        return view('banhang.404');
    }

    public function getPricing()
    {
        return view('banhang.pricing');
    }

    public function getSignin()
    {
        return view('dangky');
    }

    public function postSignin(Request $req)
    {
        $req->validate(
            [
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|max:20',
                'fullname' => 'required',
                'repassword' => 'required|same:password'
            ],
            [
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Không đúng định dạng email',
                'email.unique' => 'Email đã có người sử  dụng',
                'password.required' => 'Vui lòng nhập mật khẩu',
                'repassword.same' => 'Mật khẩu không giống nhau',
                'password.min' => 'Mật khẩu ít nhất 6 ký tự'
            ]
        );

        $user = new User();
        $user->full_name = $req->fullname;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->phone = $req->phone;
        $user->address = $req->address;
        $user->level = 3;  //level=1: admin; level=2:kỹ thuật; level=3: khách hàng
        $user->save();
        return redirect()->back()->with('success', 'Tạo tài khoản thành công');
    }

    public function getLogin()
    {
        return view('login');
    }

    public function postLogin(Request $req)
    {
        $req->validate(
            [
                'email' => 'required|email',
                'password' => 'required|min:6|max:20'
            ],
            [
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Không đúng định dạng email',
                'password.required' => 'Vui lòng nhập mật khẩu',
                'password.min' => 'Mật khẩu ít nhất 6 ký tự'
            ]
        );
        $credentials = ['email' => $req->email, 'password' => $req->password];
        if (Auth::attempt($credentials)) {
            return redirect('/trangchu')->with(['flag' => 'alert', 'message' => 'Đăng nhập thành công']);
        } else {
            return redirect()->back()->with(['flag' => 'danger', 'message' => 'Đăng nhập không thành công']);
        }
    }

    public function getLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('banhang.index');
    }
}

