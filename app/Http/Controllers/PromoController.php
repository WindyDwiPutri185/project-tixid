<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
        //compact->argumen pada fungsi akan sama dengan nama variabel yang akan dikirim ke blade
    }

    public function home()
    {
            //where ('field', 'value') -> mencari data
            //get() -> mengambil semua data dari hasil filter
            $promos = Promo::where('actived', 1)->get();
            return view('home', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code',
            'discount' => 'required',
            'type' => 'required',
        ],[
            'promo_code.required' => 'kode promo harus diisi',
            'promo_code.unique' => 'kode promo harus diisi dengan benar',
            'discount.required' => 'jenis diskon harus diisi',
            'type.required' => 'type harus diisi dengan %/Rupiah',
        ]);

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil membuat data film!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        //dd digunakan ketika mau cek data beneran data ada atau tidak sama kaya console.log
        // dd($request->all());
        $request->validate([
            'promo_code' => 'required|unique:promos,promo_code',
            'discount' => 'required',
            'type' => 'required',
        ],[
            'promo_code.required' => 'Judul film harus diisi',
            'Promo_code.unique' => 'kode promo harus diisi dengan benar',
            'discount.required' => 'jenis diskon harus diisi',
            'type.required' => 'type harus diisi dengan %/Rupiah',
        ]);
        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => 1
        ]);
        if ($updateData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengubah data film!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Promo::where('id', $id)->delete();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus data!');
    }

    public function toggle($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->actived = $promo->actived == 1? 0:1 ;
        $promo->save();
        return redirect()->route('staff.promos.index')->with('success', 'Status Promo Berhasil diubah!');
    }

        public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-promo.xlsx';
        // proses unduh
        return Excel::download(new PromoExport, $fileName);
    }

    public function trash()
    {
        // ORM yg digunakan terkait softdeletes
        // onlyTrashed() -> filter data yg sudah di hapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tabggal pada deleted_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya

        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    // public function datatables()
    public function datatables()
    {
        $promos = Promo::query();
        return DataTables::of($promos)
        ->addIndexColumn()
        ->addColumn('active_badge', function($promo) {
            if ($promo->actived) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('action', function($promo) {
            $btnEdit = '<a href="' . route('staff.promos.edit', $promo->id) .'" class="btn btn-primary me-1">Edit</a>';
            $btnDelete = '<form action="' . route('staff.promos.delete', $promo->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if($promo->actived) {
                $btnNonAktif = '<form action="' . route('staff.promos.nonaktif', $promo->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('PATCH') .'
                            <button type="submit" class="btn btn-warning">Non-Aktif</button>
                        </form>';
            }
            return '<div class="d-flex justify-content-center align-items-center gap-2"> ' . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['active_badge', 'action'])
        ->make(true);
    }
}
