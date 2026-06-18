<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\GD\Driver;
use Carbon\Carbon; 
use Haruncpi\LaravelIdGenerator\IdGenerator;
use App\Exports\ProductExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductImport;
use Exception;
use Maatwebsite\Excel\Validators\ValidationException; 
use Illuminate\Support\Facades\Validator; // এটি যোগ করুন

class ProductController extends Controller
{

    public function AllProduct()
    {
        // Eager Loading (with) ব্যবহার করে ক্যাটাগরি এবং সাপ্লায়ার ডেটা এক কুয়েরিতে নিয়ে আসা
        $product = Product::with(['category', 'supplier'])->latest()->get();
        
        // ভিউ ফাইলে ডাটা পাস করা
        return view('backend.product.all_product', compact('product'));
    } // End Method


    public function AddProduct()
    {
        // শুধুমাত্র প্রয়োজনীয় কলামগুলো তুলে আনা (মেমোরি সেভ করার জন্য)
        $category = Category::latest()->get(['id', 'category_name']);
        $supplier = Supplier::latest()->get(['id', 'name']);
        
        // ভিউ ফাইলে ডাটা পাস করা
        return view('backend.product.add_product', compact('category', 'supplier'));
    } // End Method


    public function StoreProduct(Request $request){ 

    // ১. ফর্ম ভ্যালিডেশন (unique রুল যুক্ত করা হয়েছে)
    $request->validate([
        'product_name'   => 'required|unique:products,product_name', // products টেবিলে name ডুপ্লিকেট হবে না
        'category_id'    => 'required',
        'supplier_id'    => 'required',
        'product_garage' => 'required',
        'product_store'  => 'required',
        'buying_date'    => 'required',
        'buying_price'   => 'required|numeric',
        'selling_price'  => 'required|numeric',
        'product_image'  => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ], [
        // আপনি চাইলে কাস্টম বাংলা এরর মেসেজও সেট করতে পারেন (ঐচ্ছিক)
        'product_name.unique' => 'This product is already added to the database!', 
    ]);

    // ২. প্রোডাক্ট কোড জেনারেট করা
    $pcode = IdGenerator::generate([
        'table' => 'products',
        'field' => 'product_code',
        'length' => 4, 
        'prefix' => 'PC' 
    ]);

    // ৩. ইমেজ প্রসেসিং এবং ডিরেক্টরি চেক
    $save_url = null;
    if ($request->hasFile('product_image')) {
        $image = $request->file('product_image');
        $manager = new ImageManager(new Driver());
        $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        
        // ফোল্ডার না থাকলে স্বয়ংক্রিয়ভাবে তৈরি করবে
        $destinationPath = public_path('upload/product');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // ইমেজ রিসাইজ এবং সেভ
        $img = $manager->read($image);
        $img->resize(300, 300)->save($destinationPath.'/'.$name_gen);
        $save_url = 'upload/product/'.$name_gen;
    }

    // ৪. ডাটাবেজে প্রোডাক্ট সংরক্ষণ
    Product::create([
        'product_name'   => $request->product_name,
        'category_id'    => $request->category_id,
        'supplier_id'    => $request->supplier_id,
        'product_code'   => $pcode,
        'product_garage' => $request->product_garage,
        'product_store'  => $request->product_store,
        'buying_date'    => $request->buying_date,
        'expire_date'    => $request->expire_date ? $request->expire_date : null, // নাল হ্যান্ডলিং
        'buying_price'   => $request->buying_price,
        'selling_price'  => $request->selling_price,
        'product_image'  => $save_url,
    ]);

    // ৫. নোটিফিকেশন এবং রিডাইরেক্ট
    $notification = array(
        'message' => 'Product Inserted Successfully',
        'alert-type' => 'success'
    );

    return redirect()->route('all.product')->with($notification); 
    } // End Method



    public function EditProduct($id)
    {
        // ১. প্রোডাক্টটি খুঁজে বের করা (না পেলে অটোমেটিক ৪MD/৪০৪ এরর দেবে)
        $product = Product::findOrFail($id);
        
        // ২. শুধুমাত্র প্রয়োজনীয় কলামগুলো তুলে আনা (মেমোরি অপ্টিমাইজেশন)
        $category = Category::latest()->get(['id', 'category_name']);
        $supplier = Supplier::latest()->get(['id', 'name']);
        
        // ৩. ভিউতে ডাটা পাস করা
        return view('backend.product.edit_product', compact('product', 'category', 'supplier'));
    } // End Method



    public function UpdateProduct(Request $request)
    {
        // ১. ব্যাকএন্ড ভ্যালিডেশন (unique রুল এবং বর্তমান ID ইগনোর করা হয়েছে)
        $product_id = $request->id;
        
        $request->validate([
            // products টেবিলে product_name ইউনিক হবে, কিন্তু বর্তমান $product_id এর জন্য এটি ছাড় পাবে
            'product_name'   => 'required|unique:products,product_name,' . $product_id,
            'category_id'    => 'required',
            'supplier_id'    => 'required',
            
            // যদি প্রোডাক্ট কোডও ইউনিক রাখতে চান, তাহলে নিচের রুলটি ব্যবহার করতে পারেন:
            'product_code'   => 'required|unique:products,product_code,' . $product_id,
            
            'product_garage' => 'required',
            'product_store'  => 'required',
            'buying_date'    => 'required',
            'buying_price'   => 'required|numeric',
            'selling_price'  => 'required|numeric',
            'product_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            // কাস্টম বাংলা এরর মেসেজ
            'product_name.unique' => 'Another product with this name already exists in the database!',
            'product_code.unique' => 'This product code has been used in another product!',
        ]);

        // ২. বর্তমান প্রোডাক্টটি ডাটাবেজ থেকে খুঁজে বের করা
        $product = Product::findOrFail($product_id);

        // ৩. আপডেটের জন্য প্রাথমিক ডেটা অ্যারে তৈরি
        $updateData = [
            'product_name'   => $request->product_name,
            'category_id'    => $request->category_id,
            'supplier_id'    => $request->supplier_id,
            'product_code'   => $request->product_code,
            'product_garage' => $request->product_garage,
            'product_store'  => $request->product_store,
            'buying_date'    => $request->buying_date,
            'expire_date'    => $request->expire_date ? $request->expire_date : null, // নাল হ্যান্ডলিং
            'buying_price'   => $request->buying_price,
            'selling_price'  => $request->selling_price,
        ];

        // ৪. ইউজার নতুন ইমেজ আপলোড করলে তা প্রসেস করা
        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            
            // ডিরেক্টরি চেক ও তৈরি
            $destinationPath = public_path('upload/product');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // পুরানো ইমেজটি সার্ভার থেকে ডিলিট করা (যদি থাকে)
            if ($product->product_image && file_exists(public_path($product->product_image))) {
                unlink(public_path($product->product_image));
            }

            // নতুন ইমেজ রিসাইজ ও সেভ করা
            $img = $manager->read($image);
            $img->resize(300, 300)->save($destinationPath . '/' . $name_gen);
            
            // আপডেট অ্যারেতে ইমেজের পাথ যুক্ত করা
            $updateData['product_image'] = 'upload/product/' . $name_gen;
        }

        // ৫. ডাটাবেজে একবারে আপডেট রান করা
        $product->update($updateData);

        // ৬. নোটিফিকেশন রেডি করে রিডাইরেক্ট করা
        $notification = [
            'message'    => 'Product Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('all.product')->with($notification);
    } // End Method


    public function DeleteProduct($id)
    {
        // ১. প্রোডাক্টটি একবারই খুঁজে বের করা (ডুপ্লিকেট কুয়েরি এড়াতে)
        $product = Product::findOrFail($id);

        // ২. ইমেজটি সার্ভারে আসলেই আছে কিনা এবং সেটি ডিফল্ট ইমেজ কিনা তা চেক করে ডিলিট করা
        if ($product->product_image && file_exists(public_path($product->product_image))) {
            
            // সাবধানতা: যাতে কোনোভাবে নো-ইমেজ বা ডিফল্ট কোনো ফাইল ডিলিট না হয়ে যায়
            if (!str_contains($product->product_image, 'no_image.jpg')) {
                unlink(public_path($product->product_image));
            }
        }

        // ৩. ডাটাবেজ থেকে প্রোডাক্টের রেকর্ডটি ডিলিট করা
        $product->delete();

        // ৪. টোস্টার/সুইট-অ্যালার্ট নোটিফিকেশন রেডি করা
        $notification = [
            'message'    => 'Product Deleted Successfully',
            'alert-type' => 'success'
        ];

        // ৫. আগের পেজে ব্যাক করা
        return redirect()->back()->with($notification);
    } // End Method


    public function BarcodeProduct($id)
    {
        $product = Product::findOrFail($id);
        
        return view('backend.product.barcode_product', [
            'product' => $product
        ]);
    } // End Method

    public function ImportProduct(){

        return view('backend.product.import_product');

    }// End Method 

    public function Import(Request $request)
    {
        // ১. ব্যাক-এন্ড ভ্যালিডেশন
        $validator = Validator::make($request->all(), [
            'import_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ], [
            'import_file.required' => 'Please select an excel file.',
            'import_file.mimes'    => 'Please upload only .xlsx, .xls, or .csv files. Images or other formats are not allowed.',
            'import_file.max'      => 'The file size must not exceed 10 MB.', // ফাইল সাইজের এরর মেসেজ
        ]);

        // ভ্যালিডেশন ফেইল করলে টোস্টার এবং ব্লেড ফাইল উভয়েই এরর পাঠানো
        if ($validator->fails()) {
            $notification = [
                'message'    => $validator->errors()->first('import_file'), // টোস্টারে ১ম এররটি দেখাবে
                'alert-type' => 'error'
            ];
            
            return redirect()->back()
                ->withErrors($validator) // এটি ব্লেড ফাইলে সব এরর (Multiple Errors) পাঠাবে
                ->withInput()
                ->with($notification);
        }

        try {
            // ২. এক্সেল ফাইল ইম্পোর্ট
            Excel::import(new ProductImport, $request->file('import_file'));

            $notification = [
                'message'    => 'Product Imported Successfully',
                'alert-type' => 'success'
            ];
            return redirect()->back()->with($notification);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            // এক্সেল ফাইলের ভেতরের সব রো-ভ্যালিডেশন এরর একসাথে ধরার জন্য
            $failures = $e->failures();
            $errorMessages = [];

            foreach ($failures as $failure) {
                // row নম্বর এবং এরর মেসেজ একসাথে সাজানো হচ্ছে
                $errorMessages[] = "Row " . $failure->row() . ": " . implode(', ', $failure->errors());
            }

            // সব এরর ব্লেড ফাইলের $errors ব্যাগে পাঠিয়ে দেওয়া হচ্ছে
            return redirect()->back()->withErrors($errorMessages)->withInput();

        } catch (\Exception $e) {
            // অন্যান্য সাধারণ বা ডাটাবেজ এরর হ্যান্ডেল করার জন্য
            $notification = [
                'message'    => 'Error: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }

    }


    public function Export(){

        return Excel::download(new ProductExport,'products.xlsx');

    }// End Method 
}
