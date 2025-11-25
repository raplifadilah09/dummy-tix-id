<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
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

    public function datatables()
    {
        $movies = Movie::query();
        return Datatables::of($movies)
            ->addIndexColumn()
            ->addColumn('imgPoster', function ($movie) {
                $imgUrl = asset('storage/' . $movie->poster);
                return '<img src="' . $imgUrl . '" width="120">';
            })
            ->addColumn('activeBadge', function ($movie) {
                if ($movie['actived'] == 1) {
                    return '<span class="badge bg-success">Aktif</span>';
                } else {
                    return '<span class="badge bg-danger">Non-Aktif</span>';
                }
            })
            ->addColumn('btnActions', function ($movie) {
                $btnDetail = '<button class=btn btn-secondary me-2" onclick=\'showModal (' . json_encode($movie) . ')\'>Detail</button>';

                $btnEdit = ' <a href="' . route('admin.movies.edit', $movie['id']) . '" class="btn btn-primary me-2">Edit</a>';

                $btnDelete = '<form action="' . route('admin.movies.delete', $movie['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field("DELETE") . '
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>';

                if ($movie['actived'] == 1) {
                    $btnNonAktif = '<form action="' . route('admin.movies.deactive', $movie['id']) . '" method="POST">' .
                        csrf_field() .
                        method_field('PATCH') . '
                            <button type="submit" class="btn btn-danger me-2">Non Aktif</button>
                        </form>';
                } else {
                    $btnNonAktif = '';
                }

                return '<div class="d-flex gap-2">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';

            })

            ->rawColumns(['imgPoster', 'activeBadge', 'btnActions'])
            ->make(true);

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
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'age_rating.required' => 'Usia minimal film harus diisi',
            'poster.required' => 'Poster film harus diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis minimal 10 karakter',
        ]);

        // Simpan poster
        $poster = $request->file('poster');
        $namaFile = rand(1, 10) . '-poster.' . $poster->getClientOriginalExtension();
        $path = $poster->storeAs('poster', $namaFile, 'public');

        // Simpan data film
        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);

        return $createData
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil membuat data!')
            : redirect()->back()->with('error', 'Gagal menambahkan data!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Tampilkan film di halaman home (user).
     */
    public function home()
    {
        $movies = Movie::where('actived', 1)
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();

        return view('home', compact('movies'));
    }

    public function homeMovies()
    {
        $movies = Movie::where('actived', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('movies', compact('movies'));
    }

    /**
     * Menampilkan jadwal tayang film tertentu.
     */
    public function movieSchedule(Request $request, $movie_id)
    {
        $sortirHarga = $request->sortirHarga;
        $sortirAlfabet = $request->sortirAlfabet;


        $movie = Movie::where('id', $movie_id)
            ->with([
                'schedules' => function ($q) use ($sortirHarga) {
                    if ($sortirHarga) {
                        $q->orderBy('price', $sortirHarga);
                    }
                },
                'schedules.cinema'
            ])
            ->firstOrFail();


        if ($sortirAlfabet === 'ASC') {
            $movie->schedules = $movie->schedules->sortBy(function ($schedule) {
                return $schedule->cinema->name;
            })->values();
        } elseif ($sortirAlfabet === 'DESC') {
            $movie->schedules = $movie->schedules->sortByDesc(function ($schedule) {
                return $schedule->cinema->name;
            })->values();
        }

        return view('schedule.detail-film', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'age_rating.required' => 'Usia minimal film harus diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis minimal 10 karakter',
        ]);

        $movie = Movie::findOrFail($id);
        $path = $movie->poster;

        // Jika ada file poster baru, hapus lama dan simpan baru
        if ($request->file('poster')) {
            if (Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }

            $poster = $request->file('poster');
            $namaFile = rand(1, 10) . '-poster.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('poster', $namaFile, 'public');
        }

        // Update data film
        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);

        return $updateData
            ? redirect()->route('admin.movies.index')->with('success', 'Berhasil mengubah data!')
            : redirect()->back()->with('error', 'Gagal mengubah data!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();

        if ($schedules > 0) {
            return redirect()->route('admin.movies.index')
                ->with('error', 'Tidak dapat menghapus data film! Data tertaut dengan jadwal tayang.');
        }

        $movie = Movie::findOrFail($id);

        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }

        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus data film!');
    }

    /**
     * Toggle status aktif/non-aktif film.
     */
    public function toggle($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = $movie->actived == 1 ? 0 : 1;
        $movie->save();

        return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil diubah!');
    }

    /**
     * Export data film ke Excel.
     */
    public function exportExcel()
    {
        return Excel::download(new MovieExport, 'data-film.xlsx');
    }


    public function chart ()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }
}
