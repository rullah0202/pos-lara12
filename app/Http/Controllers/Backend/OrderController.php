<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Orderdetails;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function FinalInvoice(Request $request){

        $rtotal = ((float)($request->total));
        $rpay = ((float)($request->pay));
        $mtotal = ((float)($rtotal-$rpay));
        $data = array();
        $data['customer_id'] = $request->customer_id;
        $data['order_date'] = date('d-m-y', strtotime($request->order_date));
        $data['order_status'] = $request->order_status;
        $data['total_products'] = $request->total_products;
        $data['sub_total'] = ((float)($request->sub_total));
        $data['vat'] = $request->vat;

        $data['invoice_no'] = 'EPOS'.mt_rand(10000000,99999999);
        $data['total'] = ((float)($request->total));
        $data['payment_status'] = $request->payment_status;
        $data['pay'] = $request->pay;
        $data['due'] = $mtotal;
        $data['created_at'] = Carbon::now(); 

        $order_id = Order::insertGetId($data);
        $contents = Cart::content();
 
        $pdata = array();
        foreach($contents as $content){
            $pdata['order_id'] = $order_id;
            $pdata['product_id'] = $content->id;
            $pdata['quantity'] = $content->qty;
            $pdata['unitcost'] = $content->price;
            $pdata['total'] = $content->total;
            
            $insert = Orderdetails::insert($pdata); 

        } // end foreach


        $notification = array(
            'message' => 'Order Complete Successfully',
            'alert-type' => 'success'
        );

        Cart::destroy();

        return redirect()->route('dashboard')->with($notification);

    } // End Method 


    public function PendingOrder()
    {
        // eager loading এবং অর্ডার শর্টিং করা হয়েছে পারফরম্যান্স বাড়ানোর জন্য
            $orders = Order::with('customer')
               ->where('order_status', 'pending')
               ->latest()
               ->get();

        return view('backend.order.pending_order', compact('orders'));
    } // End Method


    public function CompleteOrder()
    {
        // customer রিলেশন লোড করা হয়েছে এবং নতুন কমপ্লিট অর্ডারগুলো আগে দেখাবে
        $orders = Order::with('customer')
            ->where('order_status', 'complete')
            ->latest()
            ->get();

        return view('backend.order.complete_order', compact('orders'));
    } // End Method



    public function OrderDetails($order_id){

        $order = Order::where('id',$order_id)->first();

        $orderItem = Orderdetails::with('product')->where('order_id',$order_id)->orderBy('id','DESC')->get();
        return view('backend.order.order_details',compact('order','orderItem'));

    }// End Method 


    public function OrderStatusUpdate(Request $request)
    {
        $order_id = $request->id;

        // ডাটাবেজ ট্রানজেকশন শুরু (যাতে সব আপডেট একসাথে সফল হয়)
        DB::transaction(function () use ($order_id) {
            
            // ১. অর্ডারের সব প্রোডাক্ট আইটেম নিয়ে আসা
            $products = Orderdetails::where('order_id', $order_id)->get();
            
            // ২. লুপ চালিয়ে প্রতিটি প্রোডাক্টের স্টক (Store) থেকে কোয়ান্টিটি মাইনাস করা
            foreach ($products as $item) {
                Product::where('id', $item->product_id)->update([
                    'product_store' => DB::raw("product_store - {$item->quantity}")
                ]);
            }

            // ৩. অর্ডারের স্ট্যাটাস 'complete' করা
            Order::findOrFail($order_id)->update([
                'order_status' => 'complete'
            ]);
            
        }); // ট্রানজেকশন শেষ

        // সফল নোটিফিকেশন
        $notification = [
            'message'    => 'Order Done Successfully',
            'alert-type' => 'success'
        ]; 

        return redirect()->route('pending.order')->with($notification);
    } // End Method



    public function StockManage()
    {
        // ক্যাটাগরি এবং সাপ্লায়ার রিলেশনসহ স্টক ডেটা তুলে আনা হয়েছে (যদি রিলেশনশিপ মডেলে থাকে)
        // select() ব্যবহার করা হয়েছে যেন ডাটাবেজের ওপর চাপ কম পড়ে
        $product = Product::with(['category', 'supplier'])
            ->select('id', 'product_name', 'product_code', 'category_id', 'supplier_id', 'selling_price', 'product_store', 'product_image')
            ->latest()
            ->get();

        return view('backend.stock.all_stock', compact('product'));
    } // End Method


    public function OrderInvoice($order_id)
    {
        // ১. অর্ডার ডেটা নিয়ে আসা (আইডি না পাওয়া গেলে ৪০৪ এরর দেখাবে, সাইট ক্র্যাশ করবে না)
        $order = Order::with('customer')->where('id', $order_id)->firstOrFail();

        // ২. অর্ডারের সব প্রোডাক্ট আইটেম নিয়ে আসা
        $orderItem = Orderdetails::with('product')->where('order_id', $order_id)->orderBy('id', 'DESC')->get();

        // ৩. পিডিএফ ভিউ লোড করা এবং সঠিক মেথড (setOptions) ব্যবহার করা
        $pdf = Pdf::loadView('backend.order.order_invoice', compact('order', 'orderItem'))
                ->setPaper('a4')
                ->setOptions([
                    'tempDir' => public_path(),
                    'chroot'  => public_path(),
                ]);

        // ৪. ইনভয়েস নম্বর সহ পিডিএফ ডাউনলোড করা (এতে ফাইল ওভাররাইট হবে না)
        return $pdf->download('invoice_' . $order->invoice_no . '.pdf');
    } // End Method



    public function PendingDue()
    {
        // কাস্টমার রিলেশন একসাথে লোড (Eager Loading) করা হয়েছে পারফরম্যান্স বৃদ্ধির জন্য
        $alldue = Order::with('customer')
            ->where('due', '>', 0) // সংখ্যা হিসেবে ০ দেওয়া ভালো (স্ট্রিং '0' এর চেয়ে)
            ->orderBy('id', 'DESC')
            ->get();

        return view('backend.order.pending_due', compact('alldue'));
    } // End Method



    public function OrderDueAjax($id)
    {
        // শুধুমাত্র প্রয়োজনীয় কলামগুলো তুলে আনা হয়েছে ডেটা সিকিউরিটি এবং স্পিড বাড়ানোর জন্য
        $order = Order::select('id', 'pay', 'due', 'total', 'invoice_no')
                    ->findOrFail($id);
                    
        return response()->json($order);
    } // End Method



    public function UpdateDue(Request $request)
    {
        // ১. ব্যাক-এন্ড সিকিউরিটি ভ্যালিডেশন
        $request->validate([
            'id'  => 'required',
            'due' => 'required|numeric|min:0', // ইউজার যে টাকা এখন পে করল
        ]);

        $order_id = $request->id;
        $new_paid_amount = $request->due; // মোডাল ফর্মের ইনপুট থেকে আসা নতুন পেমেন্ট

        // ২. ডাটাবেজ থেকে অর্ডারটি একবারই খুঁজে বের করা
        $order = Order::findOrFail($order_id);

        // ৩. সেফটি চেক: নতুন পেমেন্ট যেন বর্তমান ডিউ এর চেয়ে বেশি না হয়
        if ($new_paid_amount > $order->due) {
            $notification = [
                'message'    => 'Error: Payment amount cannot be greater than the current due!',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }

        // ৪. গাণিতিক হিসাব-নিকাশ
        $updated_due = $order->due - $new_paid_amount;  // বর্তমান ডিউ থেকে নতুন পেমেন্ট বিয়োগ
        $updated_pay = $order->pay + $new_paid_amount;  // আগের পেইড এর সাথে নতুন পেমেন্ট যোগ

        // ৫. ডাটাবেজ আপডেট করা
        $order->update([
            'due'            => $updated_due,
            'pay'            => $updated_pay, 
            // পুরো টাকা শোধ হয়ে গেলে পেমেন্ট স্ট্যাটাস অটোমেটিক 'paid' হয়ে যাবে
            'payment_status' => ($updated_due <= 0) ? 'paid' : $order->payment_status,
        ]);

        // ৬. নোটিফিকেশন মেসেজ
        $notification = [
            'message'    => 'Due Amount Updated Successfully',
            'alert-type' => 'success'
        ]; 

        return redirect()->route('pending.due')->with($notification);
    } // End Method
 
}
