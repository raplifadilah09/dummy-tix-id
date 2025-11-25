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
        // Cinema::all() -> mengambil semua data pada model Cinema (tabel cinemas)
        // mengirim data dr controller ke blade -> compact()
        // isi compact sma dengan nama variable
        return view('admin.cinema.index', compact('cinemas'));
    }

     public function datatables()
{
    $cinemas = Cinema::query();

    return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function ($cinema) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-primary btn-sm me-2">Edit</a>';

            $btnDelete = '
                <form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST" style="display:inline;">
                    ' . csrf_field() . method_field("DELETE") . '
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            ';

            // Tombol nonaktif opsional
            if ($cinema->actived == 1) {
                $btnNonAktif = '
                    <form action="' . route('admin.cinemas.deactive', $cinema->id) . '" method="POST" style="display:inline;">
                        ' . csrf_field() . method_field("PUT") . '
                        <button type="submit" class="btn btn-warning btn-sm">Non Aktif</button>
                    </form>
                ';
            } else {
                $btnNonAktif = '';
            }

            return '<div class="d-flex gap-1">' . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location'=> 'required|min:10',
        ], [
            'name.required'=> 'Nama Bioskop harus diisi',
            'location.required'=> 'Lokasi Bioskop harus diisi',
            'location.min'=> 'Lokasi Bioskop minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location'=> $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil tambah data Bioskop!');
        } else {
            return redirect()->back()->with('error','Gagal silahkan coba lagi!');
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
        //edit($id) -> $id diambil dari route {id}
        $cinema = Cinema::find($id);
        // find() : mencari berdasarkan id
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'=> 'required',
            'location'=> 'required|min:10',
        ], [
            'name.required'=> 'Nama Bisokop harus diis',
            'location.required'=> 'Lokasi Bioskop harus diisi',
            'location.min'=> 'Lokasi Bioskop minimal 10 karakter',
        ]);

        $updateData = Cinema::where('id', $id)->update([
            'name'=> $request->name,
            'location'=> $request->location,
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error','gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error','Tidak dapat menghapus data bisokop! Data tertaut dengan jadwal tayang');
        }
        Cinema::where ('id', $id)->forceDelete();
        return redirect()->route('admin.cinemas.index')->with('success','Berhasil hapus data!');
    }
    public function exportExcel()
    {
        $fileName = 'data-bioskop.xlsx';
        return Excel::download(new CinemaExport, $fileName);
    }

      public function trash()
    {
        $cinemaTrash = Cinema::onlyTrashed()->with(['cinema', 'movie'])->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }
      public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema ->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinema = cinema::onlyTrashed()->find($id);
        $cinema->forceDelete();
        return redirect()->back()->witttth('success', 'Berhasil menghapus data secara permanen!');
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function ($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact( 'schedules'));
    }

}
