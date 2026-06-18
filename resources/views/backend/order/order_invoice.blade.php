<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Invoice</title>

    <style type="text/css">
        * {
            font-family: Verdana, Arial, sans-serif;
        }
        table {
            font-size: 12px;
            border-collapse: collapse;
        }
        tr line-height {
            line-height: 1.5;
        }
        .font {
            font-size: 14px;
        }
        .gray {
            background-color: #f8fafc;
        }
        .authority {
            text-align: right;
            margin-top: 50px;
        }
        .authority h5 {
            margin-top: 5px;
            color: #1e3a8a;
        }
        .thanks p {
            color: #1e3a8a;
            font-size: 16px;
            font-weight: normal;
            font-family: serif;
            margin-top: 30px;
        }
        .product-table th, .product-table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

  <!-- কোম্পানির তথ্য -->
  <table width="100%" style="background: #f8fafc; padding: 15px 20px; border-bottom: 3px solid #1e3a8a;">
    <tr>
        <td valign="top">
            <h2 style="color: #1e3a8a; font-size: 28px; margin: 0;"><strong>Easy Shop</strong></h2>
        </td>
        <td align="right" class="font" style="line-height: 1.5; color: #334155;">
            <strong>Easy Shop Ltd.</strong><br>
            Email: rahmat@rullah.com<br>
            Mob: 1245454545<br>
            Dhaka 1216, Mirpur: #36/1/B, Shah Ali Bagh<br>
        </td>
    </tr>
  </table>

  <br/>

  <!-- কাস্টমার এবং ইনভয়েস বিবরণী -->
  <table width="100%" style="background: #f8fafc; padding: 15px 20px; border: 1px solid #e2e8f0;" class="font">
    <tr>
        <td width="50%" valign="top" style="line-height: 1.6; color: #334155;">
            <h4 style="color: #1e3a8a; margin-top: 0; text-uppercase; font-size: 12px;">Billing To:</h4>
            <strong>Customer Name:</strong> {{ $order->customer->name ?? 'N/A' }}<br>
            <strong>Customer Email:</strong> {{ $order->customer->email ?? 'N/A' }}<br>
            <strong>Customer Phone:</strong> {{ $order->customer->phone ?? 'N/A' }}<br>
            <strong>Address:</strong> {{ $order->customer->address ?? 'N/A' }}<br>
            <strong>Shop Name:</strong> {{ $order->customer->shopname ?? 'N/A' }}
        </td>
        <td width="50%" align="right" valign="top" style="line-height: 1.6; color: #334155;">
            <h3 style="color: #1e3a8a; margin-top: 0;">Invoice: #{{ $order->invoice_no }}</h3>
            <strong>Order Date:</strong> {{ $order->order_date }}<br>
            <strong>Order Status:</strong> <span style="color: #ef4444; font-weight: bold;">{{ $order->order_status }}</span><br>
            <strong>Payment Status:</strong> {{ $order->payment_status }}<br>
            <strong>Total Pay:</strong> ${{ number_format($order->pay, 2) }}<br>
            <strong>Total Due:</strong> ${{ number_format($order->due, 2) }}
        </td>
    </tr>
  </table>

  <br/>
  <h3 style="color: #1e3a8a; font-size: 16px;">Products Description</h3>

  <!-- প্রোডাক্ট টেবিল -->
  <table width="100%" class="product-table">
    <thead style="background-color: #1e3a8a; color:#FFFFFF;">
      <tr class="font">
        <th>Image</th>
        <th>Product Name</th>
        <th>Product Code</th>
        <th align="center">Quantity</th>
        <th align="right">Price</th>
        <th align="right">Total(+Vat)</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orderItem as $item)
      <tr class="font" style="color: #334155;">
        <td align="center">
            @if(!empty($item->product->product_image) && file_exists(public_path($item->product->product_image)))
                <img src="{{ public_path($item->product->product_image) }}" height="50px" width="50px" style="object-fit: cover;">
            @else
                <img src="{{ public_path('upload/no_image.jpg') }}" height="50px" width="50px">
            @endif
        </td>
        <td>{{ $item->product->product_name ?? 'N/A' }}</td>
        <td align="center">{{ $item->product->product_code ?? 'N/A' }}</td>
        <td align="center">{{ $item->quantity }}</td>
        <td align="right">${{ number_format($item->product->selling_price, 2) }}</td>
        <td align="right" style="font-weight: bold; color: #1e3a8a;">${{ number_format($item->total, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- সাবটোটাল এবং টোটাল ক্যালকুলেশন -->
  <table width="100%" style="padding: 15px 0;">
    <tr>
        <td align="right">
            <h4 style="margin: 5px 0; color: #475569;"><span style="color: #475569; font-weight: normal;">Subtotal:</span> ${{ number_format($order->total, 2) }}</h4>
            <h3 style="margin: 5px 0; color: #1e3a8a;"><span style="color: #1e3a8a;">Total:</span> ${{ number_format($order->total, 2) }} USD</h3>
        </td>
    </tr>
  </table>

  <!-- থ্যাঙ্ক ইউ মেসেজ -->
  <div class="thanks">
    <p>Thanks For Buying Products..!!</p>
  </div>

  <!-- অথরিটি সিগনেচার -->
  <div class="authority">
      <p style="color: #94a3b8;">-----------------------------------</p>
      <h5>Authority Signature</h5>
  </div>

</body>
</html>
