<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide;

class AdminSlideController extends Controller
{
    public function getList()
    {
        $slides = Slide::all();
        return view('admin.slide.list', compact('slides'));
    }

    public function getAdd()
    {
        return view('admin.slide.add');
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'image' => 'required|image'
        ]);

        $slide = new Slide();
        $slide->link = $request->link ?? '';
        
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move('source/image/slide', $filename);
            $slide->image = $filename;
        }
        
        $slide->save();
        return redirect()->route('admin.slide.list')->with('thongbao', 'Thêm slide thành công');
    }

    public function getEdit($id)
    {
        $slide = Slide::find($id);
        return view('admin.slide.edit', compact('slide'));
    }

    public function postEdit(Request $request, $id)
    {
        $slide = Slide::find($id);
        $slide->link = $request->link ?? '';
        
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move('source/image/slide', $filename);
            $slide->image = $filename;
        }
        
        $slide->save();
        return redirect()->route('admin.slide.list')->with('thongbao', 'Cập nhật slide thành công');
    }

    public function getDelete($id)
    {
        $slide = Slide::find($id);
        if($slide) $slide->delete();
        return redirect()->route('admin.slide.list')->with('thongbao', 'Xóa slide thành công');
    }
}
