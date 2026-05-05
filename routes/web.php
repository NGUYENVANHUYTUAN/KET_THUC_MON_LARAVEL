<?php

use App\Http\Controllers\Ptb1Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\GiaiController;
use Illuminate\Http\Request;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminBillController;
use App\Http\Controllers\AdminSlideController;
use App\Http\Controllers\AdminCouponController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello', function () {
    return view('examples.hello');
});

Route::get('/hello2', [HelloController::class, 'showHello']);

// Hiển thị form và xử lý
Route::get('ptb1', [Ptb1Controller::class, 'showPtb1']);
Route::post('ptb1', [Ptb1Controller::class, 'giaiPtb1']);

Route::get('ptb1linh', [GiaiController::class, 'showPtb1Linh']);
Route::post('ptb1linh', [GiaiController::class, 'giaiPtb1Linh']);

use App\Http\Controllers\CarController;

Route::resource('cars', CarController::class);


// ---------------KIỂM TRA ĐỀ B: RESTAURANT-------------
// Home — all categories
Route::get('/restaurant', [RestaurantController::class, 'index'])->name('restaurant.index');

// Category listing
Route::get('/category/{category}', [RestaurantController::class, 'category'])->name('restaurant.category');

// Detail page
Route::get('/restaurant/{id}', [RestaurantController::class, 'show'])->name('restaurant.show');

// Create form
Route::get('/restaurant/create', [RestaurantController::class, 'create'])->name('restaurant.create');

// Store
Route::post('/restaurant', [RestaurantController::class, 'store'])->name('restaurant.store');

// Edit form
Route::get('/restaurant/{id}/edit', [RestaurantController::class, 'edit'])->name('restaurant.edit');

// Update
Route::put('/restaurant/{id}', [RestaurantController::class, 'update'])->name('restaurant.update');

// Delete
Route::delete('/restaurant/{id}', [RestaurantController::class, 'destroy'])->name('restaurant.destroy');

// Route xem giao diện các trang web ban hàng
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;

Route::get('/', [PageController::class, 'getIndex'])->name('banhang.index.root');
Route::get('/trangchu', [PageController::class, 'getIndex'])->name('banhang.index');
Route::get('/chitiet/{sanpham_id}', [PageController::class, 'getChiTiet'])->name('banhang.chitiet');
Route::get('/add-to-cart/{id}', [PageController::class, 'addToCart'])->name('banhang.addtocart');
Route::get('product-detail', [PageController::class, 'getProductDetail'])->name('banhang.product-detail');
Route::get('shopping-cart', [PageController::class, 'getShoppingCart'])->name('banhang.shopping-cart');
Route::get('checkout', [PageController::class, 'getCheckout'])->name('banhang.getdathang');
Route::post('checkout', [PageController::class, 'postCheckout'])->name('banhang.postdathang');
Route::get('/del-cart/{id}', [PageController::class, 'delCartItem'])->name('banhang.xoagiohang');
Route::get('/update-cart/{id}', [PageController::class, 'updateCart'])->name('banhang.updatecart');
Route::get('about', [PageController::class, 'getAbout'])->name('banhang.about');
Route::get('contacts', [PageController::class, 'getContact'])->name('banhang.contacts');
Route::post('contacts', [PageController::class, 'postContact'])->name('banhang.contacts.post');
Route::get('login', [PageController::class, 'getLogin'])->name('banhang.login');
Route::get('signup', [PageController::class, 'getSignup'])->name('banhang.signup');
Route::get('product-type/{type}', [PageController::class, 'getProductType'])->name('banhang.product-type');

//đăng ký và đăng nhập của khách hàng
Route::get('/dangky',[PageController::class,'getSignin'])->name('getsignin');
Route::post('/dangky',[PageController::class,'postSignin'])->name('postsignin');

Route::get('/dangnhap',[PageController::class,'getLogin'])->name('getlogin');
Route::post('/dangnhap',[PageController::class,'postLogin'])->name('postlogin');

//đăng xuất
Route::get('/dangxuat',[PageController::class,'getLogout'])->name('getlogout');

// Login Admin
Route::get('/admin/dangnhap',[UserController::class,'getLogin'])->name('admin.getLogin');
Route::post('/admin/dangnhap',[UserController::class,'postLogin'])->name('admin.postLogin');
Route::get('/admin/dangxuat',[UserController::class,'getLogout'])->name('admin.getLogout');

// Group Admin
use App\Http\Controllers\AdminDashboardController;

Route::group(['prefix'=>'admin','middleware'=>'adminLogin'],function(){
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::group(['prefix'=>'category'],function(){
         Route::get('danhsach',[CategoryController::class,'getCateList'])->name('admin.getCateList');
         Route::get('them',[CategoryController::class,'getCateAdd'])->name('admin.getCateAdd');
         Route::post('them',[CategoryController::class,'postCateAdd'])->name('admin.postCateAdd');
         Route::get('xoa/{id}',[CategoryController::class,'getCateDelete'])->name('admin.getCateDelete');
         Route::get('sua/{id}',[CategoryController::class,'getCateEdit'])->name('admin.getCateEdit');
         Route::post('sua/{id}',[CategoryController::class,'postCateEdit'])->name('admin.postCateEdit');
     });

     Route::group(['prefix'=>'product'],function(){
         Route::get('danhsach',[AdminProductController::class,'getList'])->name('admin.product.list');
         Route::get('them',[AdminProductController::class,'getAdd'])->name('admin.product.add');
         Route::post('them',[AdminProductController::class,'postAdd']);
         Route::get('xoa/{id}',[AdminProductController::class,'getDelete'])->name('admin.product.delete');
         Route::get('sua/{id}',[AdminProductController::class,'getEdit'])->name('admin.product.edit');
         Route::post('sua/{id}',[AdminProductController::class,'postEdit']);
     });

     Route::group(['prefix'=>'user'],function(){
         Route::get('danhsach',[AdminUserController::class,'getList'])->name('admin.user.list');
         Route::get('them',[AdminUserController::class,'getAdd'])->name('admin.user.add');
         Route::post('them',[AdminUserController::class,'postAdd']);
         Route::get('xoa/{id}',[AdminUserController::class,'getDelete'])->name('admin.user.delete');
         Route::get('sua/{id}',[AdminUserController::class,'getEdit'])->name('admin.user.edit');
         Route::post('sua/{id}',[AdminUserController::class,'postEdit']);
     });

     Route::group(['prefix'=>'bill'],function(){
         Route::get('danhsach',[AdminBillController::class,'getList'])->name('admin.bill.list');
          Route::get('suly',[AdminBillController::class,'getProcess'])->name('admin.bill.process');
         Route::get('chitiet/{id}',[AdminBillController::class,'getDetail'])->name('admin.bill.detail');
         Route::get('xoa/{id}',[AdminBillController::class,'getDelete'])->name('admin.bill.delete');
          Route::post('status/{id}',[AdminBillController::class,'postUpdateStatus'])->name('admin.bill.status');
     });

     Route::group(['prefix'=>'slide'],function(){
         Route::get('danhsach',[AdminSlideController::class,'getList'])->name('admin.slide.list');
         Route::get('them',[AdminSlideController::class,'getAdd'])->name('admin.slide.add');
         Route::post('them',[AdminSlideController::class,'postAdd']);
         Route::get('xoa/{id}',[AdminSlideController::class,'getDelete'])->name('admin.slide.delete');
         Route::get('sua/{id}',[AdminSlideController::class,'getEdit'])->name('admin.slide.edit');
         Route::post('sua/{id}',[AdminSlideController::class,'postEdit']);
     });

     Route::group(['prefix'=>'contact'],function(){
         Route::get('danhsach',[AdminBillController::class,'getContactList'])->name('admin.contact.list');
         Route::get('chitiet/{id}',[AdminBillController::class,'getContactDetail'])->name('admin.contact.detail');
         Route::post('reply/{id}',[AdminBillController::class,'postContactReply'])->name('admin.contact.reply');
         Route::get('xoa/{id}',[AdminBillController::class,'getContactDelete'])->name('admin.contact.delete');
     });

     Route::group(['prefix'=>'coupon'],function(){
         Route::get('danhsach',[AdminCouponController::class,'getList'])->name('admin.coupon.list');
         Route::get('them',[AdminCouponController::class,'getAdd'])->name('admin.coupon.add');
         Route::post('them',[AdminCouponController::class,'postAdd'])->name('admin.coupon.postAdd');
         Route::get('xoa/{id}',[AdminCouponController::class,'getDelete'])->name('admin.coupon.delete');
     });
});
Route::get('pricing', [PageController::class, 'getPricing'])->name('banhang.pricing');
Route::get('404', [PageController::class, 'get404'])->name('banhang.404');
Route::get('order-tracking', [PageController::class, 'getOrderTracking'])->name('banhang.order-tracking');
Route::post('order-review/{id}', [PageController::class, 'postOrderReview'])->name('banhang.order-review');
Route::get('wishlist', [App\Http\Controllers\PageController::class, 'getWishlist'])->name('banhang.wishlist');
Route::get('add-wishlist/{id}', [App\Http\Controllers\PageController::class, 'addToWishlist'])->name('banhang.add-wishlist');
Route::get('del-wishlist/{id}', [App\Http\Controllers\PageController::class, 'removeFromWishlist'])->name('banhang.del-wishlist');

// Quên mật khẩu
Route::get('forget-password', [PageController::class, 'getInputEmail'])->name('getForgetPassword');
Route::post('forget-password', [PageController::class, 'postInputEmail'])->name('postInputEmail');

// Thông tin cá nhân
Route::get('profile', [PageController::class, 'getProfile'])->name('banhang.profile');
Route::post('profile', [PageController::class, 'postProfile'])->name('banhang.post-profile');

// Coupon
Route::get('check-coupon', [PageController::class, 'checkCoupon'])->name('banhang.check-coupon');
