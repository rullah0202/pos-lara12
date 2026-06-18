<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\GD\Driver;
use Carbon\Carbon;

class CustomerController extends Controller
{
     public function AllCustomer(){

        $customer = Customer::latest()->get();
        return view('backend.customer.all_customer',compact('customer'));
    } // End Method 


    public function AddCustomer(){
         return view('backend.customer.add_customer');
    } // End Method 


    public function StoreCustomer(Request $request)
    {
        // 1. Professional Validation (All Fields with Proper Rules)
        $request->validate([
            'name'           => 'required|string|max:200',
            'email'          => 'required|email|unique:customers,email|max:200',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:255',
            'shopname'       => 'nullable|string|max:200',
            'account_holder' => 'nullable|string|max:200',
            'account_number' => 'nullable|string|max:100',
            'bank_name'      => 'nullable|string|max:200',
            'bank_branch'    => 'nullable|string|max:200',
            'city'           => 'nullable|string|max:100',
            'image'          => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ], [
            // Custom Validation Messages (Optional)
            'name.required'  => 'Customer name is required.',
            'email.required' => 'Customer email is required.',
            'email.unique'   => 'This email is already registered.',
            'image.required' => 'Please upload a customer image.',
        ]);

        // 2. Image Processing (Intervention Image v3 Standard)
        $save_url = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            
            // Unique Name Generation
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            
            // Ensure folder exists
            $upload_path = public_path('upload/customer/');
            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            // Image Read, Resize and Save
            $img = $manager->read($image);
            $img->resize(300, 300)->save($upload_path . $name_gen);
            
            // Database Storage URL Path
            $save_url = 'upload/customer/' . $name_gen;
        }

        // 3. Eloquent ORM standard model insert
        Customer::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'shopname'       => $request->shopname,
            'account_holder' => $request->account_holder,
            'account_number' => $request->account_number,
            'bank_name'      => $request->bank_name,
            'bank_branch'    => $request->bank_branch,
            'city'           => $request->city,
            'image'          => $save_url,
            'created_at'     => Carbon::now(),
        ]);

        // Notification array
        $notification = [
            'message'    => 'Customer Inserted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('all.customer')->with($notification);
    } // End Method


    public function EditCustomer($id){

        $customer = Customer::findOrFail($id);
        return view('backend.customer.edit_customer',compact('customer'));

    } // End Method 


    public function UpdateCustomer(Request $request)
    {
        $customer_id = $request->id;

        // ১. ব্যাকএন্ড ভ্যালিডেশন (ডাটাবেজ নিরাপদ রাখার জন্য)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer_id,
        ], [
            'name.required' => 'Customer name is required',
            'email.required' => 'Customer email is required',
        ]);

        // ২. কাস্টমার ডাটা খুঁজে বের করা
        $customer = Customer::findOrFail($customer_id);

        // ৩. বেসিক ডাটা অ্যারে তৈরি
        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'shopname'       => $request->shopname,
            'account_holder' => $request->account_holder,
            'account_number' => $request->account_number,
            'bank_name'      => $request->bank_name,
            'bank_branch'    => $request->bank_branch,
            'city'           => $request->city,
        ];

        // ৪. যদি নতুন ইমেজ আপলোড করা হয়
        if ($request->file('image')) {
            $image = $request->file('image');
            
            // পুরাতন ইমেজ সার্ভার থেকে ডিলিট করা (যদি থেকে থাকে)
            if ($customer->image && file_exists(public_path($customer->image))) {
                unlink(public_path($customer->image));
            }

            // নতুন ইমেজ প্রোসেসিং এবং সেভ (Intervention Image v3)
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            
            // ইমেজ ডিরেক্টরি নিশ্চিত করা
            if (!file_exists(public_path('upload/customer'))) {
                mkdir(public_path('upload/customer'), 0777, true);
            }

            $img = $manager->read($image);
            $img->resize(300, 300)->save(public_path('upload/customer/' . $name_gen));
            
            // ডাটা অ্যারেতে নতুন ইমেজের পাথ যুক্ত করা
            $data['image'] = 'upload/customer/' . $name_gen;
        }

        // ৫. ডাটাবেজে সিঙ্গেল আপডেট এক্সিকিউশন
        $customer->update($data);

        // ৬. নোটিফিকেশন রেসপন্স
        $notification = [
            'message'    => 'Customer Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('all.customer')->with($notification);
    }



    public function DeleteCustomer($id){
        // ১. কাস্টমার খুঁজে বের করুন (একবারই কোয়েরি হবে)
        $customer = Customer::findOrFail($id); 
        
        // ২. ইমেজ পাথ ভেরিয়েবলে রাখুন
        $img = $customer->image; 

        // ৩. ফাইলটি আসলেই ফোল্ডারে আছে কিনা পরীক্ষা করে ডিলিট করুন (ক্র্যাশ করবে না)
        if ($img && file_exists($img)) {
            unlink($img);
        }

        // ৪. ডাটাবেজ থেকে কাস্টমার ডিলিট করুন
        $customer->delete(); 

        $notification = array(
            'message' => 'Customer Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    } // End Method




}
 