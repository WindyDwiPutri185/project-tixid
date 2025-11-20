<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
// class untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
// class untuk membuat td pada table excel
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::orderby('role', 'asc')->get();
    }

    // menentukan isi th
    public function headings():array
    {
        return ['No', 'Nama Lengkap', 'Email', 'Role', 'Tanggal Berkunjung'];
    }

    // mengisi td
    public function map($user):array
    {
        return [
            ++$this->key,
            $user->name,
            $user->email,
            $user->role,
            Carbon::parse($user->created_at)->format('d-m-Y')
        ];
    }
}
