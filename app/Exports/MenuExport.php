<?php

namespace App\Exports;

use App\Models\Menu;
// proses memanipulasi tanggal dan waktu
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class MenuExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // menentukan data yang akan dimunculkan di excel
        return Menu::orderBy('created_at', 'DESC')->get();
    }

    // menentukan th
    public function headings(): array
    {
        return ['No', 'Nama Makanan', 'Deskripsi Menu', 'Poster', 'Tipe Menu', 'Status Aktif'];
    }

    // menentukan td
    public function map($menu): array
    {
        return[
            // menambahkan $key diatas dari 1 dst
            ++$this->key,
            $menu->menu_name,
            $menu->menu_description,
            // poster berupa url -> asset()
            asset("storage") . "/" . $menu->poster,
            $menu->menu_type,
            // jika actived 1 munculkan 'aktif', tidak muncul 'non-aktif'
            $menu->actived == 1 ? 'Aktif' : 'Non-Aktif'
        ];
    }
}
