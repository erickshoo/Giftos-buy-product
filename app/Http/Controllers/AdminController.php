<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\category;

class AdminController extends Controller
{
    public function View_category()
    {
        $data =  category::all();

        return view('admin.category', compact('data'));
    }

    public function add_category(Request $request)
    {
        $category = new category();
        $category->category_name = $request->input('category');
        $category->save();

        toastr()->closeButton()->timeOut(5000)->addSuccess('Category added successfully!');

        return redirect()->back();
    }
    public function delete_function($id)
    {
     $data = category::find($id);

     $data->delete();

     return redirect()->back();
     
    }
}
