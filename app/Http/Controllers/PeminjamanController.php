<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Peralatan;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Peminjam;
use App\Models\Ruang;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjaman::with([
            'peminjam',
            'ruang',
            'detailPeminjaman.peralatan'
        ])->latest()->get();

        return view('peminjaman.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peminjaman.create', [
            'peminjam' => Peminjam::all(),
            'ruang' => Ruang::all(),
            'peralatan' => Peralatan::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required',
            'ruang_id' => 'required',
            'tanggal_pengajuan' => 'required|date',
            'tanggal_pakai' => 'required|date',
            'durasi' => 'required|integer|min:1',
            'keterangan' => 'nullable'
        ]);

        if ($request->has('peralatan')) {

            foreach ($request->peralatan as $item) {

                if (empty($item['jumlah']) || $item['jumlah'] <= 0) {
                    continue;
                }

                $peralatan = Peralatan::findOrFail($item['id']);

                if ($item['jumlah'] > $peralatan->stok) {

                    return back()->with(
                        'error',
                        'Stok tidak mencukupi'
                    );
                }
            }
        }

        DB::transaction(function () use ($request) {

            $peminjaman = Peminjaman::create([
                'peminjam_id' => $request->peminjam_id,
                'ruang_id' => $request->ruang_id,
                'tanggal_pengajuan' => $request->tanggal_pengajuan,
                'tanggal_pakai' => $request->tanggal_pakai,
                'durasi' => $request->durasi,
                'status' => 'menunggu',
                'keterangan' => $request->keterangan
            ]);

            if ($request->has('peralatan')) {

                foreach ($request->peralatan as $item) {

                    if (empty($item['jumlah']) || $item['jumlah'] <= 0) {
                        continue;
                    }

                    $peralatan = Peralatan::findOrFail($item['id']);

                    if ($item['jumlah'] > $peralatan->stok) {

                        throw new \Exception('Stok tidak mencukupi');
                    }

                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id,
                        'peralatan_id' => $peralatan->id,
                        'jumlah' => $item['jumlah']
                    ]);
                }
            }
        });

        return redirect()->route('peminjaman.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Peminjaman::with([
            'peminjam',
            'ruang',
            'detailPeminjaman.peralatan'
        ])->findOrFail($id);

        return view('peminjaman.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('peminjaman.edit', [
            'data' => Peminjaman::findOrFail($id),
            'peminjam' => Peminjam::all(),
            'ruang' => Ruang::all(),
            'peralatan' => Peralatan::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Peminjaman::with(['ruang', 'detailPeminjaman.peralatan'])->findOrFail($id);

        $request->validate([
            'tanggal_pakai' => 'required|date',
            'durasi' => 'required|integer|min:1',
            'status' => 'required'
        ]);

        if ($request->status == 'disetujui') {

            if ($data->ruang->status == 'maintenance') {
                return back()->with(
                    'error',
                    'Ruangan sedang maintenance'
                );
            }

            $mulai = Carbon::parse($data->tanggal_pakai);

            $selesai = Carbon::parse($data->tanggal_pakai)
                ->addHours($data->durasi);

            $ruangBentrokFlag = false;
            $alatBentrokFlag = false;

            $ruangBentrok = Peminjaman::where('ruang_id', $data->ruang_id)
                ->where('status', 'disetujui')
                ->where('id', '!=', $data->id)
                ->get();

            foreach ($ruangBentrok as $item) {

                $mulaiLain = Carbon::parse($item->tanggal_pakai);

                $selesaiLain = Carbon::parse($item->tanggal_pakai)
                    ->addHours($item->durasi);

                $bentrok =
                    $mulai < $selesaiLain &&
                    $selesai > $mulaiLain;

                if ($bentrok) {
                    $ruangBentrokFlag = true;
                }
            }

            foreach ($data->detailPeminjaman as $detail) {

                $peminjamanBentrok = DetailPeminjaman::with('peminjaman')
                    ->where('peralatan_id', $detail->peralatan_id)

                    ->whereHas('peminjaman', function ($query) use ($data) {

                        $query->where('status', 'disetujui')
                            ->where('id', '!=', $data->id);
                    })

                    ->get();

                $totalDipakai = 0;

                foreach ($peminjamanBentrok as $item) {

                    $mulaiLain = Carbon::parse(
                        $item->peminjaman->tanggal_pakai
                    );

                    $selesaiLain = Carbon::parse(
                        $item->peminjaman->tanggal_pakai
                    )->addHours(
                        $item->peminjaman->durasi
                    );

                    $bentrok =
                        $mulai < $selesaiLain &&
                        $selesai > $mulaiLain;

                    if ($bentrok) {
                        $totalDipakai += $item->jumlah;
                    }
                }

                if (
                    ($totalDipakai + $detail->jumlah)
                    > $detail->peralatan->stok
                ) {

                    $alatBentrokFlag = true;
                }
            }

            if ($ruangBentrokFlag && $alatBentrokFlag) {

                return back()->with(
                    'error',
                    'Ruangan dan peralatan tidak available pada jam tersebut'
                );
            }

            if ($ruangBentrokFlag) {

                return back()->with(
                    'error',
                    'Ruangan sudah dibooking pada jam tersebut'
                );
            }

            if ($alatBentrokFlag) {

                return back()->with(
                    'error',
                    'Peralatan tidak available pada jam tersebut'
                );
            }
        }

        $data->update([
            'tanggal_pakai' => $request->tanggal_pakai,
            'durasi' => $request->durasi,
            'status' => $request->status,
            'waktu_pengembalian' => $request->waktu_pengembalian,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('peminjaman.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Peminjaman::with('detailPeminjaman')->findOrFail($id);

        $data->delete();

        return redirect()->route('peminjaman.index');
    }

    public function exportPdf()
    {
        $data = Peminjaman::with([
            'peminjam',
            'ruang'
        ])->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('data'));

        return $pdf->download('laporan-peminjaman.pdf');
    }
}
