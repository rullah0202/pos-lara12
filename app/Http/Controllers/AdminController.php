<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Permission;
use File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Order;

class AdminController extends Controller
{


    public function AdminDashboard()
    {
        // ডাটাবেজ থেকে ডাটা ক্যালকুলেশন (উদাহরণস্বরূপ)
        $totalPaid = Order::sum('pay'); 
        $totalDue = Order::sum('due');
        $completeOrders = Order::where('order_status', 'complete')->count();
        $pendingOrders = Order::where('order_status', 'pending')->count();

        // compact এর মাধ্যমে ভিউ ফাইলে ডাটা পাঠানো
        return view('index', compact('totalPaid', 'totalDue', 'completeOrders', 'pendingOrders'));
    }

     public function AdminDestroy(Request $request) {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

         $notification = array(
            'message' => 'Admin Logout Successfully',
            'alert-type' => 'info'
        );


        return redirect('/logout')->with($notification);
    } // End Method 


    public function AdminLogoutPage(){

        return view('admin.admin_logout');

    }// End Method 



    public function AdminProfile(){

        $id = Auth::user()->id;
        $adminData = User::find($id);
        return view('admin.admin_profile_view',compact('adminData'));
    }// End Method 


    public function AdminProfileStore(Request $request){
        // বর্তমান ইউজারের আইডি
        $id = Auth::user()->id;

        // ১. ডাটা ভ্যালিডেশন রান করা
        $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($id)],
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'phone'    => ['required', 'string', 'max:20', Rule::unique('users')->ignore($id)],
            'photo'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // সর্বোচ্চ ২ মেগাবাইট
        ], [
            // কাস্টম বাংলা এরর মেসেজ (ঐচ্ছিক, না চাইলে এই পুরো অ্যারেটি বাদ দিতে পারেন)
            'username.required' => 'Username is required.',
            'username.unique'   => 'This username is already in use.',
            'name.required'     => 'Name is mandatory.',
            'email.required'    => 'Providing an email is mandatory.',
            'email.email'       => 'Please enter a valid email address.',
            'email.unique'      => 'This email has already been used.',
            'phone.required'    => 'Providing a phone number is mandatory.',
            'phone.unique'      => 'This phone has already been used.',
            'photo.image'       => 'The profile file must be an image.',
            'photo.max'         => 'The size of the image cannot exceed 2 megabytes.',
        ]);

        // ২. ডাটাবেজ থেকে ইউজার খোঁজা
        $data = User::find($id);
        
        // ৩. ডাটা অ্যাসাইন করা
        $data->username = $request->username;
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;

        // ৪. ইমেজ আপলোড হ্যান্ডেলিং
        if ($request->file('photo')) {
            $file = $request->file('photo');
            
            if ($data->photo && file_exists(public_path('upload/admin_image/'.$data->photo))) {
                @unlink(public_path('upload/admin_image/'.$data->photo));
            }
            
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/admin_image'), $filename);
            $data->photo = $filename; 
        }

        $data->save();

        // ৫. নোটিফিকেশন মেসেজ
        $notification = array(
            'message' => 'Admin Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }


    public function ChangePassword(){
        return view('admin.change_password');
    }// End Method 



    public function UpdatePassword(Request $request){

        /// Validation 
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',

        ]);

        /// Match The Old Password 
        if (!Hash::check($request->old_password, auth::user()->password)) {

             $notification = array(
            'message' => 'Old Password Dones not Match!!',
            'alert-type' => 'error'
             ); 
            return back()->with($notification);
           
        }

        //// Update The New Password 

        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

            $notification = array(
            'message' => 'Password Change Successfully',
            'alert-type' => 'success'
             ); 
            return back()->with($notification);

    }// End Method 

   /////////////////// Admin User All Method /////////////


    public function AllAdmin(){

        $alladminuser = User::latest()->get();
        return view('backend.admin.all_admin',compact('alladminuser'));
    }// End Method 

    public function AddAdmin(){

        $roles = Role::all();
        return view('backend.admin.add_admin',compact('roles'));
    }// End Method 


    public function StoreAdmin(Request $request)
    {
        // ব্যাকএন্ড ভ্যালিডেশন
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'name'     => ['required', 'string', 'max:255'], // name ফিল্ড ভ্যালিডেশন যোগ করা হলো
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone'    => ['required', 'string', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles'    => ['required'], // রোল সিলেক্ট করা বাধ্যতামূলক করা হলো
        ]);

        // ডাটাবেজে ডাটা সেভ করা
        $user = new User();
        $user->username = $request->username;
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->phone    = $request->phone;
        $user->password = Hash::make($request->password);
        $user->save();

        // রোল অ্যাসাইন করা
        if ($request->roles) {
            $user->assignRole($request->roles);
        }

        // নোটিফিকেশন মেসেজ তৈরি
        $notification = array(
            'message'    => 'New Admin User Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.admin')->with($notification);  
    }


    public function EditAdmin($id){

        $roles = Role::all();
        $adminuser = User::findOrFail($id);
        return view('backend.admin.edit_admin',compact('roles','adminuser'));

    }// End Method 

    public function UpdateAdmin(Request $request) {
        // ফর্ম থেকে আসা আইডি নেওয়া
        $admin_id = $request->id;

        // ১. ব্যাকএন্ড ভ্যালিডেশন (নিরাপত্তার জন্য অত্যন্ত জরুরি)
        $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($admin_id)],
            'name'  => ['required', 'string', 'max:255'],
            // unique চেক করার সময় বর্তমান ইউজারের আইডি ইগনোর করা হয়েছে যাতে নিজের ইমেইল অপরিবর্তিত রাখলে এরর না আসে
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($admin_id)],
            'phone'    => ['required', 'string', 'max:20', Rule::unique('users')->ignore($admin_id)],
            'roles' => ['required'],
        ], [
            // কাস্টম এরর মেসেজ
            'username.required'  => 'Admin username is mandatory.',
            'username.unique'   => 'This username is already in use.',
            'name.required'  => 'Admin name is mandatory.',
            'email.required' => 'Providing an email is mandatory.',
            'email.unique'   => 'This email is already being used by someone else.',
            'phone.required' => 'Providing a phone number is mandatory.',
            'phone.unique'      => 'This phone has already been used.',
            'roles.required' => 'You must select a role.',
        ]);

        // ২. অ্যাডমিন ডাটা আপডেট
        $user = User::findOrFail($admin_id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone; 
        $user->save();

        // ৩. রোল সিঙ্ক (syncRoles পুরনো রোল মুছে স্বয়ংক্রিয়ভাবে নতুন রোল বসিয়ে দেয়)
        if ($request->roles) {
            $user->syncRoles($request->roles);
        }

        // ৪. নোটিফিকেশন এবং রিডাইরেক্ট
        $notification = array(
            'message' => 'Admin User Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.admin')->with($notification);  
    }
    // End Method

    public function DeleteAdmin($id)
    {
        // ১. ডাটাবেজ থেকে অ্যাডমিন খুঁজে বের করা (না পেলে সরাসরি 404 দেখাবে)
        $user = User::findOrFail($id);

        // [নিরাপত্তা চেক - ঐচ্ছিক] লগইন থাকা অবস্থায় নিজেকে নিজে ডিলিট করা বন্ধ করতে চাইলে:
        if (Auth::user()->id == $user->id) {
            $notification = array(
                'message' => 'You cannot delete yourself!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        // ২. সার্ভার থেকে প্রোফাইল ছবি ডিলিট করা (যদি ছবি থেকে থাকে)
        if ($user->photo && file_exists(public_path('upload/admin_image/' . $user->photo))) {
            @unlink(public_path('upload/admin_image/' . $user->photo));
        }

        // ৩. স্প্যাটি রোল রিলেশন টেবিল থেকে এই ইউজারের রোল ডিটাচ/রিমুভ করা
        $user->roles()->detach();

        // ৪. ডাটাবেজ থেকে ইউজার ডিলিট করা
        $user->delete();

        // ৫. সাকসেস নোটিফিকেশন
        $notification = array(
            'message' => 'Admin User and Media Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 
    }

    // End Method
}
 