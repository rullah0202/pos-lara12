<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Product([
            // এখন আপনি সরাসরি এক্সেল ফাইলের হেডার কলামের নাম ব্যবহার করতে পারবেন
            'product_name'   => $row['product_name'],
            'category_id'    => $row['category_id'],
            'supplier_id'    => $row['supplier_id'],
            'product_code'   => $row['product_code'],
            'product_garage' => $row['product_garage'] ?? null, // ফাঁকা থাকলে নাল হবে
            'product_store'  => $row['product_store'] ?? null,
            'buying_date'    => $row['buying_date'],
            'expire_date'    => $row['expire_date'],
            'buying_price'   => $row['buying_price'],
            'selling_price'  => $row['selling_price'], 
        ]);
    }

    /**
    * এক্সেল ডাটা ইম্পোর্ট করার আগে ভ্যালিডেশন রুলস
    */
    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'category_id'  => 'required|integer',
            'supplier_id'  => 'required|integer',
            'product_code' => 'required|string|unique:products,product_code', // ডুপ্লিকেট কোড আটকাবে
            'buying_price' => 'required|numeric',
            'selling_price'=> 'required|numeric',
        ];
    }
}
