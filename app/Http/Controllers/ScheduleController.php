<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // data untuk select
        $cinemas = Cinema::all();
        $movies = Movie::all();

        // with() : mengambil fungsi relasi dari model, untuk mengakses detail relasi ga cuman primary aja
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // karena hours array, jd yg divalidasi itemnya -> 'hours.*'
            'hours.*' => 'required',
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Film harus dipilih',
            'price.required' => 'Harga harus dipilih',
            'price.numeric' => 'Harga harus dipilih dengan angka',
            'hours.*.required' => 'Jam harus diisi minimak satu data jam'
        ]);

        // ambil data jika sudah ada berdasarkan bioskop dan film yg sama
        $schedule = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id' ,$request->movie_id)->first();
        // jika ada data yg bioskop dan film nya sama
        if ($schedule) {
            // ambil data jam yang sebelumnya
            $hours = $schedule['hours'];
        } else {
            // kalau blm ada data, hours dibuat kosong dlu
            $hours = [];
        }
        // gabungkan hours sebelumnya dengan hours baru dr input ($request->hours)
        $mergeHours = array_merge ($hours, $request->hours);
        // jika ada jam yg sama, hilangkan duplikasi data
        // gunakan data jam ini untuk database
        $newHours = array_unique($mergeHours);

        // updateOrCreate : mengubah data kalau udah ada, tambah klo blm ada
        $createData = Schedule::updateOrCreate([
            // acuan update berdasarkan data bioskop dan film yg sama
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ],[
            'price' => $request->price,
            'hours' => $newHours,
        ]);
        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ],[
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan format jam:menit'
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours
        ]);

        if($updateData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! Coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash()
    {
        // ORM yg digunakan terkait softdeletes
        // onlyTrashed() -> filter data yg sudah di hapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tabggal pada deleted_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya

        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    // public function datatables()
    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinema', function($schedule) {
            return $schedule->cinema ? $schedule->cinema->name : '-';
        })
        ->addColumn('movie', function($schedule) {
            return $schedule->movie ? $schedule->movie->title : '-';
        })
        ->addColumn('price', function($schedule) {
            return 'Rp ' . number_format($schedule->price, 0, ',', '.');
        })
        ->addColumn('hours', function($schedule) {
           if (!$schedule->hours) return '-';
           $hours = is_array($schedule->hours) ? $schedule->hours : explode(',', $schedule->hours);
           $html = '<ul>';
           foreach ($hours as $hour) {
            $html .= "<li>{$hour}</li>";
           }
           $html .= '</ul>';
           return $html;
        })
        ->addColumn('action', function ($schedule) {
            $btnEdit = '<a href="' . route('staff.schedules.edit', $schedule->id) .'" class="btn btn-primary btn-sm">Edit</a>';
            $btnDelete = '<form action="' .route('staff.schedules.delete',$schedule->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2"> ' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['hours', 'action', 'cinema', 'movie'])
        ->make(true);
    }
}

