<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{

    public function AllPermission()
    {
        // নতুন তৈরি করা পারমিশনগুলো তালিকার শুরুতে দেখানোর জন্য latest() ব্যবহার করা হলো
        $permissions = Permission::latest()->get();
        
        return view('backend.pages.permission.all_permission', compact('permissions'));
    } // End Method



    public function AddPermission(){

        return view('backend.pages.permission.add_permission');

    } // End Method 


    public function StorePermission(Request $request)
    {
        // ১. ব্যাকএন্ড রিকোয়েস্ট ভ্যালিডেশন (নাম অবশ্যই ইউনিক এবং গ্রুপনেম বাধ্যতামূলক)
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'group_name' => 'required',
        ], [
            'name.required' => 'The permission name field is required.',
            'name.unique' => 'This permission name already exists.',
            'group_name.required' => 'Please select or enter a permission group name.',
        ]);

        // ২. নতুন পারমিশন তৈরি করা হচ্ছে (ভ্যারিয়েবল নাম সঠিক করে $permission করা হলো)
        $permission = Permission::create([
            'name' => $request->name,
            'group_name' => $request->group_name,
            'guard_name' => 'web' // Spatie প্যাকেজের স্ট্যান্ডার্ড গার্ডনেম সেফটি নিশ্চিত করতে
        ]);

        // আইডি ১ (Super Admin) রোলটিকে খুঁজে বের করুন
        $superAdminRole = Role::find(1);
        
        if ($superAdminRole) {
            // নতুন তৈরি হওয়া পারমিশনটি সুপার এডমিনকে দিয়ে দিন
            $superAdminRole->givePermissionTo($permission);
        }

        $notification = array(
            'message' => 'Permission Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.permission')->with($notification);

    } // End Method


    public function EditPermission($id)
    {
        // নির্দিষ্ট আইডি অনুযায়ী পারমিশনটি ডাটাবেজ থেকে খুঁজে বের করা হচ্ছে
        $permission = Permission::findOrFail($id);
        
        return view('backend.pages.permission.edit_permission', compact('permission'));
    } // End Method


    public function UpdatePermission(Request $request)
    {
        $per_id = $request->id;

        // ১. ব্যাকএন্ড ভ্যালিডেশন (বর্তমান পারমিশন আইডি ইগনোর করা হয়েছে)
        $request->validate([
            'name' => 'required|unique:permissions,name,' . $per_id,
            'group_name' => 'required',
        ], [
            'name.required' => 'The permission name field is required.',
            'name.unique' => 'This permission name already exists.',
            'group_name.required' => 'Please select or enter a permission group name.',
        ]);

        // ২. নির্দিষ্ট আইডি অনুযায়ী পারমিশন ডেটা আপডেট করা হচ্ছে
        Permission::findOrFail($per_id)->update([
            'name' => $request->name,
            'group_name' => $request->group_name,
        ]);

        $notification = array(
            'message' => 'Permission Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.permission')->with($notification);

    } // End Method


    public function DeletePermission($id)
    {
        // ১. নির্দিষ্ট আইডি অনুযায়ী পারমিশনটি খুঁজে বের করা
        $permission = Permission::findOrFail($id);

        if (!is_null($permission)) {
            // ২. ডাটাবেজ ইন্টিগ্রিটি সেফটি: ডিলিট করার আগে রোলের সাথে থাকা কানেকশন রিমুভ (Reset) করা হচ্ছে
            $permission->roles()->detach();

            // ৩. পারমিশনটি পুরোপুরি ডিলিট করা হচ্ছে
            $permission->delete();
        }

        $notification = array(
            'message' => 'Permission Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    } // End Method


    ////////////////////// Roles All Method ///////////


    public function AllRoles()
    {
        // ডাটাবেজ থেকে সব রোল আইডি অনুযায়ী সিরিয়ালি নিয়ে আসা হলো
        $roles = Role::latest()->get();
        
        return view('backend.pages.roles.all_roles', compact('roles'));
    } // End Method



    public function AddRoles(){

        return view('backend.pages.roles.add_roles');

    }// End Method 


    public function StoreRoles(Request $request)
    {
        // ১. রোলের নাম অবশ্যই দিতে হবে এবং এটি রোলের টেবিলে ইউনিক (Unique) হতে হবে
        $request->validate([
            'name' => 'required|unique:roles,name',
        ], [
            'name.required' => 'The role name field is required.',
            'name.unique' => 'This role name already exists.',
        ]);

        // ২. নতুন রোল তৈরি করা হচ্ছে
        Role::create([
            'name' => $request->name, 
            'guard_name' => 'web' // Spatie বা লারাভেলের ডিফল্ট গার্ডনেম সেফটি নিশ্চিত করতে
        ]);

        $notification = array(
            'message' => 'Role Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.roles')->with($notification);

    } // End Method



    public function EditRoles($id)
    {
        // ১. ID ১ (Super Admin) হলে এডিট পেজে ঢুকতে দেওয়া হবে না, সরাসরি মেসেজসহ ব্যাক করবে
        if ($id == 1) {
            $notification = array(
                'message' => 'Super Admin Role Name Cannot Be Modified!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        // ২. নির্দিষ্ট রোলটি ডাটাবেজ থেকে খুঁজে বের করা
        $roles = Role::findOrFail($id);
        
        return view('backend.pages.roles.edit_roles', compact('roles'));
        
    } // End Method


    public function UpdateRoles(Request $request){

        $role_id = $request->id;

        // ১. ID ১ (Super Admin) হলে নাম আপডেট পুরোপুরি ব্লক, মেসেজ দিয়ে ব্যাক করবে
        if ($role_id == 1) {
            $notification = array(
                'message' => 'Super Admin Role Name Cannot Be Updated!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        // ২. রিকোয়েস্ট ভ্যালিডেশন (বর্তমান রোল আইডি-টি ইগনোর করা হয়েছে)
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role_id,
        ], [
            'name.required' => 'The role name field is required.',
            'name.unique' => 'This role name already exists.',
        ]);

        // ৩. সাধারণ রোল হলে নাম আপডেট হবে
        Role::findOrFail($role_id)->update([
            'name' => $request->name, 
        ]);

        $notification = array(
            'message' => 'Role Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.roles')->with($notification);

    } // End Method




    public function DeleteRoles($id)
    {
        // ১. ID ১ (Super Admin) হলে সম্পূর্ণ ব্লক, কোনো অ্যাকশন হবে না
        if ($id == 1) {
            $notification = array(
                'message' => 'Super Admin Role Cannot Be Deleted!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        $role = Role::findOrFail($id);

        if (!is_null($role)) {
            // ২. রোল ডিলিট না করে শুধুমাত্র পারমিশনগুলো রিমুভ (Reset) করা হচ্ছে
            $role->syncPermissions([]); 
            
            // নোট: আপনি যদি Spatie প্যাকেজ ব্যবহার না করে কustom রিলেশন ব্যবহার করেন, তবে নিচের লাইনটি লিখবেন:
            // $role->permissions()->detach();
        }

        $notification = array(
            'message' => 'Role Permissions Reset Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    } // End Method



    //////////////// Add Roles Permission All Method ////////////


    public function AddRolesPermission()
    {
        // ১. যে সকল রোলের সাথে কোনো পারমিশন যুক্ত নেই, শুধুমাত্র সেগুলো ডাটাবেজ থেকে আনা হচ্ছে
        $roles = DB::table('roles')
            ->whereNotIn('id', function ($query) {
                $query->select('role_id')->from('role_has_permissions');
            })
            ->get();

        // ২. সমস্ত পারমিশন এবং পারমিশন গ্রুপ নিয়ে আসা হচ্ছে
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();

        // ৩. ভিউ ফাইলে ডাটা পাঠানো হচ্ছে
        return view('backend.pages.roles.add_roles_permission', compact('roles', 'permissions', 'permission_groups'));
        
    } // End Method


    public function StoreRolesPermission(Request $request)
    {
        // ১. ব্যাকএন্ড ভ্যালিডেশন (রোল এবং পারমিশন সিলেক্ট করা বাধ্যতামূলক)
        $request->validate([
            'role_id' => 'required',
            'permission' => 'required|array|min:1',
        ], [
            'role_id.required' => 'Please select a role.',
            'permission.required' => 'Please select at least one permission.',
        ]);

        // ২. নির্দিষ্ট রোলটি ডাটাবেজ থেকে খুঁজে বের করা
        $role = Role::findOrFail($request->role_id);
        $permissions = $request->permission;

        // ৩. Spatie স্ট্যান্ডার্ড অনুযায়ী এক ক্লিকে সব পারমিশন সিঙ্ক করা (ডাটাবেজে মাত্র ১ বার কুয়েরি চলবে)
        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        $notification = array(
            'message' => 'Role Permission Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.roles.permission')->with($notification);

    } // End Method


    public function AllRolesPermission()
    {
        // Spatie Eloquent Model ব্যবহার করে রোল এবং পারমিশন ইগার লোড করা হলো
        $roles = Role::with('permissions')->latest()->get();
        
        return view('backend.pages.roles.all_roles_permission', compact('roles'));
    } // End Method


    public function AdminEditRoles($id)
    {
        // ১. ID ১ (Super Admin) হলে মডিফিকেশন পেজে ঢুকতে দেওয়া হবে না, সরাসরি ব্যাক করবে
        if ($id == 1) {
            $notification = array(
                'message' => 'Super Admin Role Permissions Cannot Be Edited!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        // ২. রোল এবং তার সাথে থাকা পারমিশনগুলো একসাথে ডাটাবেজ থেকে নিয়ে আসা হচ্ছে
        $role = Role::with('permissions')->findOrFail($id);
        
        // ৩. সমস্ত পারমিশন এবং পারমিশন গ্রুপ তুলে আনা হচ্ছে
        $permissions = Permission::all();
        $permission_groups = User::getpermissionGroups();

        return view('backend.pages.roles.edit_roles_permission', compact('role', 'permissions', 'permission_groups')); 

    } // End Method


    public function RolePermissionUpdate(Request $request, $id){

        // ১. ID ১ (Super Admin) হলে কোনো আপডেট হবে না, সরাসরি ব্যাক করবে
        if ($id == 1) {
            $notification = array(
                'message' => 'Super Admin Role Cannot Be Updated!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        $role = Role::findOrFail($id);
        $permissions = $request->permission;

        // ২. পারমিশন সিলেক্ট করা থাকলে সিঙ্ক করবে, না থাকলে সব পারমিশন মুছে রিসেট করবে
        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        } else {
            // ফর্মের সব চেকবক্স খালি করে সাবমিট করলে রোল থেকে সব পারমিশন রিমুভ হয়ে যাবে
            $role->syncPermissions([]); 
        }

        $notification = array(
            'message' => 'Role Permission Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.roles.permission')->with($notification);

    } // End Method



    public function AdminDeleteRoles($id){ 
        // ১ নম্বর ID (Super Admin) হলে সম্পূর্ণ ব্লক
        if ($id == 1) {
            $notification = array(
                'message' => 'Super Admin Role Cannot Be Modified or Deleted!',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        $role = Role::findOrFail($id); 

        if (!is_null($role)) { 
            // রোলের সব পারমিশন ডিটাচ/রিমুভ করবে (Reset)
            $role->permissions()->detach(); 
            
            // নোট: আপনি যদি Spatie Permission প্যাকেজ ব্যবহার করেন, তবে নিচের লাইনটি লিখুন:
            $role->syncPermissions([]); 
        } 

        $notification = array( 
            'message' => 'Role Permissions Reset Successfully', 
            'alert-type' => 'success' 
        ); 

        return redirect()->back()->with($notification); 
    } // End Method

}
 