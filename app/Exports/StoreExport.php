<?php

namespace App\Exports;

use App\Models\Store;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class StoreExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // menentukan data yang akan dimunculkan di excel
        return Store::orderBy('created_at', 'DESC')->get();
    }

    // menentukan th
    public function headings(): array
    {
        return ['No', 'Nama Store', 'Lokasi'];
    }

    // menentukan td
    public function map($store): array
    {
        return[
            // menambahkan $key diatas dari 1 dst
            ++$this->key,
            $store->name,
            $store->location
        ];
    }
}
