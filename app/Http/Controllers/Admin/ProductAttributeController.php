<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DefaultAttribute;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $attributes = DefaultAttribute::all();
        return view('admin.product_attribute.create', compact('attributes'));
    }

    public function manage()
    {
        $attributes = DefaultAttribute::all();
        
        return view('admin.product_attribute.manage', compact('attributes'));
    }

    public function createAttribute(Request $request)
    {
        $validate_data = $request->validate([
            'attribute_value' => 'unique:default_attributes|max:150|min:1',
        ]);

        DefaultAttribute::create($validate_data); 

        return redirect()->back()->with('success', 'Default Attribute Added Successfully');
    }



    public function showAttribute($id)
    {
        $attribute_info = DefaultAttribute::findOrFail($id);

        return view('admin.product_attribute.edit', compact('attribute_info'));
    }


    public function updateAttribute(Request $request, $id)
    {
        $attribute = DefaultAttribute::findOrFail($id);

        $validate_data = $request->validate([
            'attribute_value' => 'unique:default_attributes,attribute_value,'.$attribute->id.'|max:150|min:1',
        ]);
        $attribute->update($validate_data);

        return redirect()->back()->with('success', 'Attribute Updated Successfully');
    }

    public function deleteAttribute($id)
    {
        $attribute = DefaultAttribute::findOrFail($id);
        $attribute->delete();

        return redirect()->back()->with('success', 'Attribute Deleted Successfully');
    }
}
