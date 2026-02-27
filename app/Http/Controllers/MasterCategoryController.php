<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class MasterCategoryController extends Controller
{
    public function storeCat(Request $request)
    {
        $validate_data = $request->validate([
            'category_name' => 'unique:categories|max:150|min:5',
        ]);

        Category::create($validate_data);

        return redirect()->back()->with('success', 'Category added successfully');
    }


    public function showCat($id)
    {
        $category_info = Category::findOrFail($id);

        return view('admin.category.edit', compact('category_info'));
    }


    public function updateCat(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validate_data = $request->validate([
            'category_name' => 'unique:categories,category_name,'.$category->id.'|max:150|min:5',
        ]);
        $category->update($validate_data);

        return redirect()->back()->with('success', 'Category Updated Successfully');
    }

    public function deleteCat($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category Deleted Successfully');
    }
}