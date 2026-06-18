<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
    * ডাটাবেজ থেকে ডাটা কালেকশন নেওয়া
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // সম্পর্কের (Relationship) ডাটা দেখানোর জন্য eager loading (with) ব্যবহার করা ভালো
        return Product::with(['category', 'supplier'])->get();
    }

    /**
    * এক্সেল ফাইলের একদম উপরে টেবিলের হেডার সেট করা
    * @return array
    */
    public function headings(): array
    {
        return [
            'Product Name',
            'Category',
            'Supplier',
            'Product Code',
            'Garage',
            'Store',
            'Buying Date',
            'Expire Date',
            'Buying Price',
            'Selling Price'
        ];
    }

    /**
    * প্রতিটি কলামে ঠিক কোন ডাটাটি বসবে তা ম্যাপ করা (ID এর বদলে নাম দেখানোর জন্য)
    * @param mixed $product
    * @return array
    */
    public function map($product): array
    {
        return [
            $product->product_name,
            $product->category->category_name ?? 'N/A', // ক্যাটাগরির নাম (যদি রিলেশন থাকে)
            $product->supplier->name ?? 'N/A',          // সাপ্লায়ারের নাম (যদি রিলেশন থাকে)
            $product->product_code,
            $product->product_garage,
            $product->product_store,
            $product->buying_date,
            $product->expire_date,
            number_format($product->buying_price, 2),  // প্রাইস ফরম্যাট করা
            number_format($product->selling_price, 2), // প্রাইস ফরম্যাট করা
        ];
    }

    /**
    * এক্সেল শিটের প্রফেশনাল স্টাইলিং (হেডার কালার, বোল্ড টেক্সট ইত্যাদি)
    * @param Worksheet $sheet
    * @return array
    */
    public function styles(Worksheet $sheet)
    {
        return [
            // ১ নাম্বার রো (Header Row) স্টাইল করা
            1 => [
                'font' => [
                    'bold' => true, 
                    'color' => ['argb' => 'FFFFFFFF'] // হোয়াইট টেক্সট
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1E3A8A'] // প্রফেশনাল নেভি ব্লু ব্যাকগ্রাউন্ড
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ]
            ],
        ];
    }
}
