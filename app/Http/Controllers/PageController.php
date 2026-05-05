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
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

class PageController extends Controller
{
    //hàm trả về trang chủ
    public function getIndex(Request $request){
        $slides = Slide::all();

        $search = $request->input('s');
        if ($search) {
            $new_products = Product::where('name', 'like', "%$search%")
                ->orWhere('description', 'like', "%$search%")
                ->paginate(12);
            $top_products = collect();
            $promotion_products = collect();
            $all_products = collect();
        } else {
            //lấy về sản phẩm mới hiển thị ra trang chủ
            $new_products = Product::where('new', 1)->orderBy('id', 'DESC')->paginate(8);

            //lấy về sản phẩm đề nghị hiển thị ra trang chủ
            $top_products = Product::where('promotion_price', '<>', 0)->paginate(8);

            //lấy về sản phẩm khuyến mãi hiển thị ra trang chủ
            $promotion_products = Product::where('promotion_price', '<>', 0)->paginate(4);

            //lấy về tất cả sản phẩm
            $all_products = Product::orderBy('id', 'DESC')->paginate(12);
        }
       
        return view('banhang.index', compact('slides', 'new_products', 'top_products', 'promotion_products', 'all_products', 'search'));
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

    public function postContact(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'message' => 'required'
        ]);

        $contact = new \App\Models\Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->status = 'not_responded';
        $contact->save();

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất có thể!');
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

    public function updateCart(Request $request, $id){
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        if($oldCart) {
            $cart = new Cart($oldCart);
            $qty = $request->input('qty');
            if ($qty > 0) {
                $cart->updateQuantity($id, $qty);
            } else {
                $cart->removeItem($id);
            }
            if(count($cart->items) > 0){
                Session::put('cart', $cart);
            }else{
                Session::forget('cart');
            }
        }
        return redirect()->back();
    }

    public function getCheckout()
    {
        return view('banhang.checkout');
    }

    public function postCheckout(Request $request){
        if (!Session::has('cart')) {
            return redirect()->back()->with('danger', 'Giỏ hàng của bạn đang trống.');
        }
        $cart=Session::get('cart');
        $customer=new \App\Models\Customer();
        $customer->name=$request->input('name');
        $customer->gender=$request->input('gender');
        $customer->email=$request->input('email');
        $customer->address=$request->input('address');
        $customer->phone_number=$request->input('phone_number');
        $customer->note=$request->input('notes') ?? '';
        $customer->save();

        $bill=new \App\Models\Bill();
        $bill->id_customer=$customer->id;
        $bill->date_order=date('Y-m-d');
        $bill->shipping_fee = $request->input('shipping_fee') ?? 0;
        $bill->discount = $request->input('discount_value') ?? 0;
        $bill->total = ($cart->totalPrice + $bill->shipping_fee) - $bill->discount;
        $bill->payment=$request->input('payment_method') ?? 'COD';
        $bill->note=$request->input('notes') ?? '';
        $bill->status = 'new';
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

        // Send order success email
        $billWithDetails = \App\Models\Bill::with('bill_detail.product')->find($bill->id);
        $sentData = [
            'subject' => 'Xác nhận đơn hàng thành công #' . $bill->id,
            'title' => 'Cảm ơn bạn đã đặt hàng!',
            'body' => 'Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý.',
            'order' => $billWithDetails
        ];
        Mail::to($customer->email)->send(new SendMail($sentData));

        return redirect()->route('banhang.order-tracking', ['email' => $request->input('email')])->with('success', 'Đặt hàng thành công! Một email xác nhận đã được gửi đến địa chỉ của bạn.');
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

    public function getOrderTracking(Request $request)
    {
        $bills = [];
        $email = $request->input('email');
        
        if (Auth::check() && !$email) {
            $email = Auth::user()->email;
        }

        if ($email) {
            $bills = \App\Models\Bill::with('bill_detail.product')
                ->join('customer', 'bills.id_customer', '=', 'customer.id')
                ->leftJoin('order_reviews', 'bills.id', '=', 'order_reviews.id_bill')
                ->where('customer.email', $email)
                ->select('bills.*', 'customer.name as customer_name', 'order_reviews.rating', 'order_reviews.comment as review_comment')
                ->orderBy('bills.id', 'desc')
                ->get();
        }
        return view('banhang.order_tracking', compact('bills', 'email'));
    }

    public function postOrderReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $review = new \App\Models\OrderReview();
        $review->id_bill = $id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        return redirect()->back()->with('success', 'Cảm ơn bạn đã đánh giá đơn hàng!');
    }

    public function getWishlist()
    {
        $wishlistIds = Session::get('wishlist', []);
        $products = Product::whereIn('id', $wishlistIds)->get();
        return view('banhang.wishlist', compact('products'));
    }

    public function addToWishlist($id)
    {
        $wishlist = Session::get('wishlist', []);
        if (!in_array($id, $wishlist)) {
            $wishlist[] = (int)$id;
            Session::put('wishlist', $wishlist);
        }
        return redirect()->back()->with('success', 'Đã thêm vào sản phẩm yêu thích!');
    }

    public function removeFromWishlist($id)
    {
        $wishlist = Session::get('wishlist', []);
        if (($key = array_search($id, $wishlist)) !== false) {
            unset($wishlist[$key]);
            Session::put('wishlist', array_values($wishlist));
        }
        return redirect()->back()->with('success', 'Đã xóa khỏi sản phẩm yêu thích!');
    }
    public function getInputEmail()
    {
        return view('emails.input-email');
    }

    public function postInputEmail(Request $req)
    {
        $email = $req->txtEmail;
        $user = User::where('email', $email)->first();
        
        if ($user) {
            $sentData = [
                'subject' => 'Yêu cầu cấp lại mật khẩu từ shop bánh',
                'title' => 'Mật khẩu mới của bạn là:',
                'body' => '123456'
            ];
            
            Mail::to($email)->send(new SendMail($sentData));
            
            $user->password = Hash::make('123456');
            $user->save();
            
            return redirect()->route('banhang.login')->with(['flag' => 'success', 'message' => 'Mật khẩu mới đã được gửi tới email của bạn!']);
        } else {
            return redirect()->back()->with('message', 'Email không tồn tại trong hệ thống');
        }
    }
    public function getProfile()
    {
        if (!Auth::check()) return redirect()->route('banhang.login');
        return view('banhang.profile');
    }

    public function postProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'full_name' => 'required',
            'password' => 'nullable|min:6',
            're_password' => 'nullable|same:password'
        ]);

        $user->full_name = $request->full_name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function checkCoupon(Request $request)
    {
        $coupon = \App\Models\Coupon::where('code', $request->code)->first();
        if ($coupon) {
            return response()->json([
                'success' => true,
                'type' => $coupon->type,
                'value' => $coupon->value
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Mã giảm giá không hợp lệ'
        ]);
    }
}

