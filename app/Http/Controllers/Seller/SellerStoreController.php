<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class SellerStoreController extends Controller
{
    public function index()
    {
        return view('seller.store.create');
    }
    
    public function manage()
    {
        $userId = auth()->id();
        $stores = Store::where('user_id', $userId)->get();
        return view('seller.store.manage',compact('stores'));
    }


    public function store(Request $request)
    {
        $validate_data = $request->validate([
            'store_name' => 'unique:stores|max:150|min:5',
            'slug' => 'required|unique:stores',
            'details' => 'required|min:5',
        ]);

        Store::create([
            'store_name' => $request->store_name,
            'slug' => $request->slug,
            'details' => $request->details,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Store Created Successfully');
    }

    public function showStore($id)
    {
        $store = Store::findOrFail($id);

        return view('seller.store.edit', compact('store'));
    }


    public function updateStore(Request $request, $id)
    {
        $store = Store::findOrFail($id);

        $validate_data = $request->validate([
            'store_name' => 'unique:stores,store_name,'.$store->id.'|max:150|min:5',
            'slug' => 'unique:stores,slug,'.$store->id.'|required',
            'details' => 'required|min:5',
        ]);
        $store->update($validate_data);

        return redirect()->back()->with('success', 'Store Updated Successfully');
    }




    public function deleteStore($id)
    {
        $store = Store::findOrFail($id);
        $store->delete();

        return redirect()->back()->with('success', 'Store Deleted Successfully');
    }

}
