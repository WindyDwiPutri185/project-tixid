<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
        // compact -> argumen pada fungsi akan sama dengan nama variabel yang akan dikirim ke blade
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop harus diisi',
            'name.min' => 'Nama Wajib diisi minimal 3 huruf',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi wajib diisi minimal 10 huruf',
        ]);

        // kirim data
        $createCinema = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        //redirect / perpindahan
        if($createCinema) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data Bioskop!');
        } else {
            return redirect()->back()->with('failed', 'Gagal membuat data Bioskop!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // validasi
       $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop harus diisi',
            'name.min' => 'Nama Wajib diisi minimal 3 huruf',
            'location.required' => 'lokasi Bioskop harus diisi',
            'location.min' => 'lokasi wajib diisi minimal 10 huruf'
        ]);

        $updateCinema = Cinema::where('id', $id)->update( [
            'name' => $request->name,
            'location' => $request->location
        ]);

        if($updateCinema) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data bioskop!');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data bioskop!');
        }
    } //

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // count(): menghitung jumlahd ata yang didapat
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('failed', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data Bioskop!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data Bioskop!');
        }
    }

    public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-bioskop.xlsx';
        // proses unduh
        return Excel::download(new CinemaExport, $fileName);
    }

        // ORM yg digunakan terkait softdeletes
        // onlyTrashed() -> filter data yg sudah di hapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tabggal pada deleted_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya

    public function trash()
    {


        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    // public function datatables()
    public function datatables()
    {
        $cinemas = Cinema::query();
        return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function($cinema) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) .'" class="btn btn-primary me-1">Edit</a>';
            $btnDelete = '<form action="' .route('admin.cinemas.delete',$cinema->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2"> ' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namarelasi', function($q) {...} : argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi) optional )
        // whereHas('namarelasi')-> Movie::whereHas('schedules') mengambil data film hanya yang memiliki relasi (memiliki data) schedules
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q){
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
