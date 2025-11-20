<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
// class untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
// class untuk membuat td pada table excel
use Maatwebsite\Excel\Concerns\WithMapping;

class CinemaExport implements FromCollection, WithHeadings, WithMapping
{
     private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cinema::all();
    }

    // menentukan isi th
    public function headings():array
    {
        return ['No', 'Nama Bioskop', 'Lokasi'];
    }

    // mengisi td
    public function map($cinema):array
    {
        return [
            ++$this->key,
            $cinema->name,
            $cinema->location,
        ];
    }
}
