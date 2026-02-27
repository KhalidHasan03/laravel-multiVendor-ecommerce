<?php

namespace App\Http\Controllers;
use App\Models\SubCategory;

use Illuminate\Http\Request;

class MasterSubcategoryController extends Controller
{
    public function storeSubCat(Request $request)
    {
        $validate_data = $request->validate([
            'subcategory_name' => 'unique:subcategories|max:150|min:5',
            'category_id' => 'required|exists:categories,id',
        ]);

        SubCategory::create($validate_data);

        return redirect()->back()->with('success', 'Subcategory added successfully');
    }


    public function showSubCat($id)
    {
        $subcategory_info = SubCategory::findOrFail($id);

        return view('admin.sub_category.edit', compact('subcategory_info'));
    }


    public function updateSubCat(Request $request, $id)
    {
        $subcategory = SubCategory::findOrFail($id);

        $validate_data = $request->validate([
            'subcategory_name' => 'unique:subcategories,subcategory_name,'.$subcategory->id.'|max:150|min:5',
        ]);
        $subcategory->update($validate_data);

        return redirect()->back()->with('success', 'Sub-Category Updated Successfully');
    }

    public function deleteSubCat($id)
    {
        $subcategory = SubCategory::findOrFail($id);
        $subcategory->delete();

        return redirect()->back()->with('success', 'Sub-Category Deleted Successfully');
    }
}
