<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Products;
use App\Models\product_images as ProductImage;
use Illuminate\Http\Request;

class SellerProductController extends Controller
{
     public function index()
    {
        $authUserId = auth()->user()->id;
        $stores = Store::where('user_id', $authUserId)->get();
        return view('seller.product.create', compact('stores'));
    }
    
    public function manage()
    {
        $currentSeller = Auth()->id();
        $products = Products::where('seller_id', $currentSeller)->get();
        return view('seller.product.manage', compact('products'));  
    }



    public function storeProduct(Request $request)
    {
        // Validate request data
        $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'required|string',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'store_id' => 'required|exists:stores,id',
            'regular_price' => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0|lt:regular_price',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'stock_quantity' => 'required|integer|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Products::create([
            'product_name' => $request->product_name,
            'description' => $request->description,
            'sku' => $request->sku,
            'seller_id' => auth()->id(),
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'store_id' => $request->store_id,
            'regular_price' => $request->regular_price,
            'discounted_price' => $request->discounted_price,
            'tax_rate' => $request->tax_rate,
            'stock_quantity' => $request->stock_quantity,
            'slug' => $request->slug,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        // Handle multiple image uploads
        if($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('product_images', 'public');
                // Save the image path to the database if needed
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Product Added Successfully!');
    }



// Edit Product
    public function showProduct($id)
    {
        $product = Products::findOrFail($id);

        return view('seller.product.edit', compact('product'));
    }


    public function updateProduct(Request $request, $id)
    {
        $product = Products::findOrFail($id);

        $validate_data = $request->validate([
            'product_name' => 'unique:products,product_name,'.$product->id.'|max:150|min:5',
            'description' => 'max:500|min:10',
            'price' => 'numeric|min:1',
            'stock_quantity' => 'numeric|min:1',
        ]);
        $product->update($validate_data);
        return redirect()->back()->with('success', 'Product Updated Successfully');
    }



// Delete Product
    public function deleteProduct($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Product Deleted Successfully');
    }
    
}
