<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Carbon\Carbon;

class CategoryController extends Controller
{
    public function AllCategory(){

        $category = Category::latest()->get();
        return view('backend.category.all_category',compact('category'));

    }// End Method


    public function StoreCategory(Request $request)
    {
        // ১. ডাটা ভ্যালিডেশন (ফাঁকা বা ডুপ্লিকেট নাম রোধ করতে)
        $request->validate([
            'category_name' => 'required|unique:categories,category_name|max:255',
        ], [
            'category_name.required' => 'A category name is required.',
            'category_name.unique' => 'This category has already been created.',
        ]);

        // ২. ডাটাবেজে ডাটা ইনসার্ট (Eloquent ORM ব্যবহার করে)
        Category::create([
            'category_name' => $request->category_name,
        ]);

        // ৩. নোটিফিকেশন মেসেজ তৈরি
        $notification = [
            'message' => 'Category Inserted Successfully',
            'alert-type' => 'success'
        ];

        // ৪. রিডাইরেক্ট
        return redirect()->route('all.category')->with($notification);  
    } // End Method



    public function EditCategory($id){
        $category = Category::findOrFail($id);
        return view('backend.category.edit_category',compact('category'));

    }// End Method


    public function UpdateCategory(Request $request)
    {
        $category_id = $request->id;

        // ১. ডাটা ভ্যালিডেশন (ডুপ্লিকেট নাম এড়াতে কারেন্ট আইডিকে ignore করা হয়েছে)
        $request->validate([
            'category_name' => 'required|max:255|unique:categories,category_name,' . $category_id,
        ], [
            'category_name.required' => 'A category name is required.',
            'category_name.unique' => 'This category name is already in use.',
        ]);

        // ২. ডাটাবেজে ডাটা আপডেট
        Category::findOrFail($category_id)->update([
            'category_name' => $request->category_name,
        ]);

        // ৩. নোটিফিকেশন মেসেজ
        $notification = [
            'message' => 'Category Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('all.category')->with($notification);   
    } // End Method


    public function DeleteCategory($id)
    {
        // ১. আইডি খুঁজে বের করে ডিলিট করা
        Category::findOrFail($id)->delete();

        // ২. নোটিফিকেশন মেসেজ তৈরি (আধুনিক শর্ট অ্যারে সিনট্যাক্স)
        $notification = [
            'message' => 'Category Deleted Successfully',
            'alert-type' => 'success'
        ];

        // ৩. পূর্বের পেজে রিডাইরেক্ট
        return redirect()->back()->with($notification);  
    } // End Method



}
 