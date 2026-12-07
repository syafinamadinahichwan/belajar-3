<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Akun;
use App\Models\KasMasuk;
use App\Models\KasMasukDet;
use App\Models\BukuBesar;

class KasMasukController extends Controller
{
    public function index()
    {
        $kasmasuk = KasMasuk::orderBy('id', 'DESC')->get();

        return view('kasmasuk.kasmasuk', [
            'kasmasuk' => $kasmasuk
        ]);
    }

    public function create()
    {
        $akun = Akun::all();

        $nomorawal = KasMasuk::max('id') + 1;

        $nomor = sprintf('KM-%05d', $nomorawal);

        return view('kasmasuk.input', [
            'akun' => $akun,
            'nomor' => $nomor,
            'nomorawal' => $nomorawal
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgltr' => 'required|date',
            'memo' => 'required|string',
            'txt1' => 'nullable|numeric|min:0',
            'txt2' => 'nullable|numeric|min:0',
            'txt3' => 'nullable|numeric|min:0'
        ]);

        $total = 0;
        $detail = [];

        for ($i = 1; $i <= 3; $i++) {

            $idakun = $request->input('idakun'.$i, 0);
            $jumlah = $request->input('txt'.$i, 0);

            if ($jumlah > 0) {

                if (!$idakun || !Akun::find($idakun)) {

                    return back()->withErrors([
                        'akun' => 'Silakan pilih akun '.$i
                    ])->withInput();
                }

                $detail[] = [
                    'idakun' => $idakun,
                    'nildb' => $jumlah
                ];

                $total += $jumlah;
            }
        }

        if ($total <= 0) {

            return back()->withErrors([
                'total' => 'Total pemasukan harus lebih dari 0.'
            ])->withInput();
        }

        DB::transaction(function () use ($request, $total, $detail) {

            $nomorawal = KasMasuk::max('id') + 1;

            $nomor = sprintf('KM-%05d', $nomorawal);

            // Simpan data Kas Masuk

            $km = new KasMasuk();

            $km->nokm = $nomor;
            $km->tglkm = $request->tgltr;
            $km->memokm = $request->memo;
            $km->jmlkmd = $total;

            $km->save();

            // Simpan data Buku Besar

            $bb = new BukuBesar();

            $bb->idtrans = $km->id;
            $bb->notran = $km->nokm;
            $bb->catatan = $request->memo;
            $bb->jmldb = $total;
            $bb->jmlcr = 0;

            $bb->save();

            // Simpan detail Kas Masuk

            foreach ($detail as $data) {

                $kmd = new KasMasukDet();

                $kmd->idkm = $km->id;
                $kmd->idakun = $data['idakun'];
                $kmd->nildb = $data['nildb'];

                $kmd->save();
            }

        });

        return redirect()
            ->route('kasmasuk.index')
            ->with('success', 'Data Kas Masuk berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kasmasuk = KasMasuk::findOrFail($id);

        $kasmasukdet = DB::table('kas_masuk_det')

            ->join(
                'akun',
                'akun.id',
                '=',
                'kas_masuk_det.idakun'
            )

            ->select(
                'akun.kdakun',
                'akun.nmakun',
                'kas_masuk_det.nildb'
            )

            ->where('kas_masuk_det.idkm', $id)

            ->get();

        return view('kasmasuk.detail', [
            'kasmasuk' => $kasmasuk,
            'kasmasukdet' => $kasmasukdet
        ]);
    }

    public function destroy($id)
    {
        $kasmasuk = KasMasuk::findOrFail($id);

        DB::transaction(function () use ($kasmasuk) {

            DB::table('kas_masuk_det')
                ->where('idkm', $kasmasuk->id)
                ->delete();

            DB::table('buku_besar')
                ->where('notran', $kasmasuk->nokm)
                ->delete();

            $kasmasuk->delete();

        });

        return redirect()
            ->route('kasmasuk.index')
            ->with('success', 'Data Kas Masuk berhasil dihapus.');
    }
}
