<?php

namespace App\Exports;

use App\Models\promo;
use Maatwebsite\Excel\Concerns\FromCollection;
// class untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
// class untuk membuat td pada table excel
use Maatwebsite\Excel\Concerns\WithMapping;
use Yajra\DataTables\Facades\DataTables;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }

     // menentukan isi th
    public function headings():array
    {
        return ['No', 'Kode Diskon', 'Total Potongan'];
    }

    // mengisi td
    public function map($promo):array
    {
        $totalpotongan = '';
        if($promo->type === 'percent'){
            $totalpotongan = $promo->discount . '%';
        }elseif($promo->type === 'rupiah'){
            $totalpotongan = 'Rp.' . number_format($promo->discount, 0, ',', '.');
        }
        return [
            ++$this->key,
            $promo->promo_code,
            $totalpotongan
        ];
    }

    // public function datatables()
    public function datatables()
    {
        $promos = Promo::query();

        return DataTables::of($promos)
        ->addIndexColumn()
        ->addColumn('action', function($promo) {
            $btnEdit = '<a href="' . route('admin.movies.edit', $promo->id) .'" class="btn btn-primary me-1">Edit</a>';
            $btnDelete = '<form action="' .route('admin.movies.delete',$promo->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2"> ' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['name', 'action', 'location'])
        ->make(true);
    }
}
