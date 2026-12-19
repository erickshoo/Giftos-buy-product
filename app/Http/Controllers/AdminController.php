<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\category;

use App\Models\Product;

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

        toastr()->timeout(1000)->closeButton()->addSuccess('Category added successfully!');

        return redirect()->back();
    }
    public function delete_category($id)
    {
     $data = category::find($id);

     $data->delete();

      toastr()->timeout(1000)->closeButton()->addSuccess('Category Deleted successfully!');

     return redirect()->back();
     
    }

    public function edit_category($id)
    {
         $data = category::find($id);
        return view('admin.edit_category',compact('data'));
    }

    public function update_category(Request $request, $id)
    {
        $data = category::find($id);
        $data->category_name = $request->category;
        $data->save();

        toastr()->timeout(1000)->closeButton()->addSuccess('Category updated successfully!');

        return redirect('/View_category ');
    }

    public function add_product()
    {
        $category = category::all();
        return view('admin.add_product',compact('category'));
    }


     public function upload_product(Request $request)
    {
          $data = new Product;

          $data->title = $request->title;

          $data->description = $request->description;

          $data->price = $request->price;

          $data->category = $request->category;

          $data->quantity = $request->qty;

            $image = $request->image;

            if($image)
            {
                $imagename = time().'.'.$image->getClientOriginalExtension();
                $request->image->move('products',$imagename);
                $data->image = $imagename;

                $data->image = $imagename;
            }

          $data->save();

          toastr()->timeout(1000)->closeButton()->addSuccess('Product added successfully!');

          return redirect()->back();

    


    }
}
    