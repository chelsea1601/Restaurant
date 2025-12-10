<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class OrderExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // menentukan data yang akan dimunculkan di excel
        return Order::with(['menu', 'store'])
        ->orderBy('created_at', 'DESC')
        ->get();
    }

    // menentukan th
    public function headings(): array
    {
        return ['No', 'Nama Store', 'Nama Makanan', 'Harga', 'Tipe Menu'];
    }

    // menentukan td
    public function map($order): array
    {
        return[
            // menambahkan $key diatas dari 1 dst
            ++$this->key,
        // Mengakses nama melalui relasi cinema()
        $order->store->name ?? 'N/A',

        // Mengakses judul melalui relasi movie()
        $order->menu->menu_name ?? 'N/A',

        $order->price ? 'Rp' . number_format($order->price, 0, ',','.'):'',
        $order->menu->menu_type ?? 'N/A'
        ];
    }
}
