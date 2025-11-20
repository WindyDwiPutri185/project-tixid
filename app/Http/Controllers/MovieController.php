<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MoviesExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function chartData()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        // karna chart hanya perlu jumlah, jdi hitung dengan count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

     public function home()
    {
        // where ('field', 'value')-> mecari data
        // get() -> mengambil semua data dari hasil filter
        //mengurutkan -> orderBy('field', 'ASC/DESC') : ASC(A-Z, 0-9, terlama-terbaru), DESC(kebalikan dari ASC)
        //limit(angka) -> mengambil sejumlah yg ditentukan
        $movies = Movie::where('actived', 1)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovies(Request $request)
    {
        // ambil value input search name = "search_movie"
        $title = $request->search_movie ;
        // cek jika input search ada sisinya, maka cari data
        if ($title != "") {
            // LIKE : mencari data yg mengandung kata tertentu
            // % depan : untuk mencari kata belakang, % belakang : mencari kata depan. % depan belakang : mencari kata di depan dan belakang
            $movies = Movie::where('title', 'LIKE', '%' .$title .'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('home_movies', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        // ambil data dari href="?price=ASC" tanda tanya
        $priceSort = $request->price;

        // ambil data film beserta schedule dan biskop pada schedule
        // 'schedules.cinema' -> karena relasu cubena adanya di schedules bukan movie
        // first() -> ambil satu data movie
        if ($priceSort) {
            // karena price adanya di schedules bukan movie, jadi urutan datanya dari schedules (relasi)
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use ($priceSort) {
                // 'schedules' => function($q) {...} : melakukan filter pada relasi
                // $q yg mewakilkan model Schedule
                $q->orderBy('price', $priceSort);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }
        return view('schedule.detail-film', compact('movie'));

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes -> bentuk file yang diizinkan untuk upload
            'poster' => 'required|mimes:jpg,jpeg,png,webp,svg',
            'description' => 'required|min:10'
        ],[
            'title.required' => 'Judul file harus diisi',
            'duration.required' => 'Durasi file harus diisi',
            'genre.required' => 'Genre file harus diisi',
            'director.required' => 'Sutradara file harus diisi',
            'age_rating.required' => 'Usia Minimal penonton harus diisi',
            'age_rating.numeric' => 'Usia Miniml penonton harus diisi dengan angka',
            'poster.required' => 'Poster harus diisi',
            'poster.mimes' => 'Poster harus diisi dengan JPG/JPEG/PNG/WEBP/SVG',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis film harus diisi minimal 10 karakter',
        ]);
        // ambil file yang di uploaad = $required->file('nama_input)
        $gambar = $request->file('poster');
        // buat nama baru di filmnya, agar menghindari nama file yang sama
        // nama file yg diinginkan = <random>-poster.png
        // getClientOriginalExtension() = mengambil extensi file (png/jpg/dll)
        $namaGambar = str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        // simpan fule ke storage, nama file gunakan nama file baru
        // storiAs('namafolder', $namafolder, 'public) : format menyimpan file
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating'=> $request->age_rating,
            'poster' => $path, // $path berisi lokasi file yang disimpan dr storeAs()
            'description' => $request->description,
            'actived'=> 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil membuat datafilm!');
        }else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact
        ('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes -> bentuk file yang diizinkan untuk upload
            'poster' => 'required|mimes:jpg,jpeg,png,webp,svg',
            'description' => 'required|min:10'
        ],[
            'title.required' => 'Judul file harus diisi',
            'duration.required' => 'Durasi file harus diisi',
            'genre.required' => 'Genre file harus diisi',
            'director.required' => 'Sutradara file harus diisi',
            'age_rating.required' => 'Usia Minimal penonton harus diisi',
            'age_rating.numeric' => 'Usia Miniml penonton harus diisi dengan angka',
            'poster.required' => 'Poster harus diisi',
            'poster.mimes' => 'Poster harus diisi dengan JPG/JPEG/PNG/WEBP/SVG',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis film harus diisi minimal 10 karakter',
        ]);
        // data sebelumnya
        $movie = Movie::find($id);
        if ($request->file ('poster')) {
            // storage_path() : cek apakah file sblmnya ada di folder storage/app/public
            $fileSebelumnya = storage_path('app/public/' .$movie['poster']);
            if (file_exists($fileSebelumnya)) {
                // hapus file sebelumnya
                unlink ($fileSebelumnya);
            }

            // ambil file yang di uploaad = $required->file('nama_input)
            $gambar = $request->file('poster');
            // buat nama baru di filmnya, agar menghindari nama file yang sama
            // nama file yg diinginkan = <random>-poster.png
            // getClientOriginalExtension() = mengambil extensi file (png/jpg/dll)
            $namaGambar = str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            // simpan fule ke storage, nama file gunakan nama file baru
            // storiAs('namafolder', $namafolder, 'public) : format menyimpan file
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
        }

        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating'=> $request->age_rating,
            // sebelum ?? (if) setelah ?? (else)
            // kalau ada $path (poster baru), ambil data baru. kalau tidak ada, ambil dr data $movie sebelumnya
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived'=> 1
        ]);
        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengubah datafilm!');
        }else {
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // count(): menghitung jumlahd ata yang didapat
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('failed', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }

        $movie = Movie::findOrfail($id);

        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil Menghapus data Film!');
    }

    public function toggle($id)
    {
        $movie = Movie::findOrfail($id);
        $movie->actived = $movie->actived == 1? 0:1;
        $movie->save();
        return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil di ubah!');
    }

    public function nonaktif($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = 0; // ubah jadi non aktif
        $movie->save();

        return redirect()->route('admin.movies.index')
                        ->with('success', 'Film berhasil dinonaktifkan!');
    }

    public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-film.xlsx';
        // proses unduh
        return Excel::download(new MovieExport, $fileName);
    }

    public function trash()
    {
        // ORM yg digunakan terkait softdeletes
        // onlyTrashed() -> filter data yg sudah di hapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tabggal pada deleted_at)
        // forceDelete() -> menghapus data secara permanen, data dihilangkan bahkan dari databasenya

        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);

        if($movie->poster && Storage::disk('public')->exists($movie->poster)) {
        Storage::disk('public')->delete($movie->poster);
        }

        $movie->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    // public function datatables()
    public function datatables()
    {
        $movies = Movie::query();
        return DataTables::of($movies)
        ->addIndexColumn()
        ->addColumn('poster', function ($movie) {
            $url = asset('storage/' . $movie->poster);
            return '<img src="' . $url . '" width="70">';
        })
        ->addColumn('actived_badge', function($movie) {
            if($movie->actived) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('action', function($movie) {
            $btnDetail = '<button type="button" class="btn btn-secondary me-2" onclick=\'showModal(' . json_encode($movie) . ')\'>Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) .'" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' .route('admin.movies.delete',$movie->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if($movie->actived) {
                $btnNonAktif = '<form action="' . route('admin.movies.nonaktif', $movie->id) .'" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('PATCH') .'
                            <button type="submit" class="btn btn-warning">Non-Aktif</button>
                        </form>';
            }
            return '<div class="d-flex justify-content-center align-items-center gap-2"> ' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['poster', 'actived_badge', 'action'])
        ->make(true);
    }
}

