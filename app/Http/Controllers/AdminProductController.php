<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\TypeProduct;

class AdminProductController extends Controller
{
    public function getList()
    {
        $products = Product::join('type_products', 'products.id_type', '=', 'type_products.id')
            ->select('products.*', 'type_products.name as type_name')
            ->orderBy('products.id', 'DESC')->get();
        return view('admin.product.list', compact('products'));
    }

    public function getAdd()
    {
        $types = TypeProduct::all();
        return view('admin.product.add', compact('types'));
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'id_type' => 'required',
            'unit_price' => 'required|numeric'
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description;
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price ?? 0;
        $product->unit = $request->unit;
        $product->new = $request->new ?? 0;
        
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move('source/image/product', $filename);
            $product->image = $filename;
        } else {
            $product->image = "";
        }
        $product->save();
        return redirect()->route('admin.product.list')->with('thongbao', 'Thêm thành công');
    }

    public function getEdit($id)
    {
        $product = Product::find($id);
        $types = TypeProduct::all();
        return view('admin.product.edit', compact('product', 'types'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'id_type' => 'required',
            'unit_price' => 'required|numeric'
        ]);

        $product = Product::find($id);
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description;
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price ?? 0;
        $product->unit = $request->unit;
        $product->new = $request->new ?? 0;

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move('source/image/product', $filename);
            $product->image = $filename;
        }
        $product->save();
        return redirect()->route('admin.product.list')->with('thongbao', 'Sửa thành công');
    }

    public function getDelete($id)
    {
        $product = Product::find($id);
        if($product) $product->delete();
        return redirect()->route('admin.product.list')->with('thongbao', 'Xóa thành công');
    }
}
