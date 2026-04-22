<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function getCateList()
    {
        $cates = Category::all();
        return view('admin.category.list', compact('cates'));
    }

    public function getCateAdd()
    {
        return view('admin.category.add');
    }

    public function postCateAdd(Request $request)
    {
        $this->validate($request, 
            ['name' => 'required|unique:type_products,name'],
            ['name.required' => 'Bạn chưa nhập tên loại sản phẩm', 'name.unique' => 'Tên loại sản phẩm đã tồn tại']
        );
        $cate = new Category();
        $cate->name = $request->name;
        $cate->description = $request->description;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = $file->getClientOriginalName();
            $file->move('source/image/product', $filename);
            $cate->image = $filename;
        } else {
            $cate->image = "";
        }
        $cate->save();
        return redirect()->route('admin.getCateList')->with('thongbao', 'Thêm thành công');
    }

    public function getCateDelete($id)
    {
        $cate = Category::find($id);
        $cate->delete();
        return redirect()->route('admin.getCateList')->with('thongbao', 'Xóa thành công');
    }

    public function getCateEdit($id)
    {
        $cate = Category::find($id);
        return view('admin.category.edit', compact('cate'));
    }

    public function postCateEdit(Request $request, $id)
    {
        $cate = Category::find($id);
        $this->validate($request, 
            ['name' => 'required'],
            ['name.required' => 'Bạn chưa nhập tên loại sản phẩm']
        );
        $cate->name = $request->name;
        $cate->description = $request->description;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = $file->getClientOriginalName();
            $file->move('source/image/product', $filename);
            $cate->image = $filename;
        }
        $cate->save();
        return redirect()->route('admin.getCateList')->with('thongbao', 'Sửa thành công');
    }
}
