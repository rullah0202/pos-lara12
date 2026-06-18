<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\GD\Driver;
use Carbon\Carbon;
use Exception;

class SupplierController extends Controller
{
    public function AllSupplier(){

        $supplier = Supplier::latest()->get();
        return view('backend.supplier.all_supplier',compact('supplier'));

    } // End Method 


    public function AddSupplier(){
         return view('backend.supplier.add_supplier');
    } // End Method 


public function StoreSupplier(Request $request)
{
    // ১. ভ্যালিডেশন এবং কাস্টম মেসেজ
    $request->validate([
        'name'  => 'required|string|unique:suppliers|max:200',
        'email' => 'required|email|unique:suppliers,email|max:200',
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // সর্বোচ্চ ২ মেগাবাইট
    ], [
        'name.required'  => 'Please enter the supplier name.',
        'name.unique'   => 'This supplier is already registered.',
        'email.required' => 'Please enter an email address.',
        'email.unique'   => 'This email is already registered.',
        'image.required' => 'Please upload a supplier image.',
    ]);

    $save_url = null;

    // ২. ইমেজ প্রসেসিং (Intervention Image v3)
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        
        // ইমেজ আপলোড ডিরেক্টরি তৈরি (যদি না থাকে)
        $upload_path = public_path('upload/supplier/');
        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        // ইউনিক নাম তৈরি
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        
        // ইমেজ ম্যানেজার দিয়ে রিসাইজ ও সেভ
        $manager = new ImageManager(new Driver());
        $img = $manager->read($image);
        $img->resize(300, 300)->save($upload_path . $name_gen);
        
        // ডাটাবেজে সেভ করার জন্য পাথ
        $save_url = 'upload/supplier/' . $name_gen;
    }

    // ৩. ডাটাবেজ ইনসার্ট (Eloquent Create Method)
    Supplier::create([
        'name'           => $request->name,
        'email'          => $request->email,
        'phone'          => $request->phone,
        'address'        => $request->address,
        'shopname'       => $request->shopname,
        'type'           => $request->type,
        'account_holder' => $request->account_holder,
        'account_number' => $request->account_number,
        'bank_name'      => $request->bank_name,
        'bank_branch'    => $request->bank_branch,
        'city'           => $request->city,
        'image'          => $save_url,
    ]);

    // ৪. নোটিফিকেশন রেসপন্স
    $notification = [
        'message'    => 'Supplier Inserted Successfully',
        'alert-type' => 'success'
    ];

    return redirect()->route('all.supplier')->with($notification);
}



 public function EditSupplier($id){

        $supplier = Supplier::findOrFail($id);
        return view('backend.supplier.edit_supplier',compact('supplier'));

    } // End Method 


public function UpdateSupplier(Request $request)
{
    $supplier_id = $request->id;

    // ১. ভ্যালিডেশন (আপডেটের সময় ইমেইল ইউনিক চেক করার নিয়ম)
    $request->validate([
        'name'  => 'required|string|max:200|unique:suppliers,name,' . $supplier_id,
        'email' => 'required|email|max:200|unique:suppliers,email,' . $supplier_id,
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ], [
        'name.required'  => 'Please enter the supplier name.',
        'name.unique'   => 'This name is already taken by another supplier.',
        'email.required' => 'Please enter an email address.',
        'email.unique'   => 'This email is already taken by another supplier.',
    ]);

    // আইডি দিয়ে সাপ্লায়ার খুঁজে বের করা
    $supplier = Supplier::findOrFail($supplier_id);

    // ২. ডাটা অ্যারে প্রস্তুত করা (কোড ডুপ্লিকেট না করার জন্য)
    $updateData = [
        'name'           => $request->name,
        'email'          => $request->email,
        'phone'          => $request->phone,
        'address'        => $request->address,
        'shopname'       => $request->shopname,
        'type'           => $request->type,
        'account_holder' => $request->account_holder,
        'account_number' => $request->account_number,
        'bank_name'      => $request->bank_name,
        'bank_branch'    => $request->bank_branch,
        'city'           => $request->city,
    ];

    // ৩. যদি ইউজার নতুন ইমেজ আপলোড করে
    if ($request->hasFile('image')) {
        $image = $request->file('image');

        // পুরাতন ইমেজটি সার্ভার থেকে নিরাপদভাবে ডিলিট করা
        if (!empty($supplier->image) && file_exists(public_path($supplier->image))) {
            @unlink(public_path($supplier->image));
        }

        // নতুন ইমেজ প্রসেসিং ও সেভ (Intervention Image v3)
        $upload_path = public_path('upload/supplier/');
        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        
        $manager = new ImageManager(new Driver());
        $img = $manager->read($image);
        $img->resize(300, 300)->save($upload_path . $name_gen);

        // আপডেটের জন্য নতুন ইমেজ পাথ যুক্ত করা
        $updateData['image'] = 'upload/supplier/' . $name_gen;
    }

    // ৪. ফাইনাল ডাটা আপডেট
    $supplier->update($updateData);

    // ৫. সফলতার নোটিফিকেশন
    $notification = [
        'message'    => 'Supplier Updated Successfully',
        'alert-type' => 'success'
    ];

    return redirect()->route('all.supplier')->with($notification);
}



public function DeleteSupplier($id)
{
    // ১. আইডি দিয়ে সাপ্লায়ার খুঁজে বের করা (না পেলে সরাসরি ৪MD৪ এরর দেখাবে)
    $supplier = Supplier::findOrFail($id);

    try {
        // ২. সার্ভার থেকে ইমেজ ফাইলটি নিরাপদভাবে ডিলিট করা
        if (!empty($supplier->image) && file_exists(public_path($supplier->image))) {
            @unlink(public_path($supplier->image)); 
            // '@' চিহ্নের কারণে ফাইলটি কোনো কারণে মিসিং থাকলেও কোড ক্র্যাশ করবে না
        }

        // ৩. ডাটাবেজ থেকে রেকর্ড ডিলিট করা
        $supplier->delete();

        // ৪. সফলতার নোটিফিকেশন
        $notification = [
            'message'    => 'Supplier and associated image deleted successfully.',
            'alert-type' => 'success'
        ];

    } catch (Exception $e) {
        // কোনো কারণে সমস্যা হলে এরর নোটিফিকেশন পাঠানো
        $notification = [
            'message'    => 'Something went wrong while deleting the supplier.',
            'alert-type' => 'error'
        ];
    }

    return redirect()->back()->with($notification);
}


 public function DetailsSupplier($id){

        $supplier = Supplier::findOrFail($id);
        return view('backend.supplier.details_supplier',compact('supplier'));

    } // End Method 

}
 