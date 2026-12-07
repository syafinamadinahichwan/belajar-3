<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Akun;
use App\Models\KasKeluar;
use App\Models\KasKeluarDet;
use App\Models\BukuBesar;

class KasKeluarController extends Controller
{
    public function index()
    {
        $kk = KasKeluar::orderBy('id', 'desc')->get();

        return view('kaskeluar.kaskeluar', [
            'kaskeluar' => $kk
        ]);
    }

    public function create()
    {
        $akun = Akun::all();

        $nomorawal = (KasKeluar::max('id') ?? 0) + 1;

        $nomor = sprintf('KK-%05d', $nomorawal);

        return view('kaskeluar.input', [
            'nomor' => $nomor,
            'nomorawal' => $nomorawal,
            'akun' => $akun
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgltr' => 'required|date',
            'memo' => 'required|string|max:255',
            'txt1' => 'nullable|integer|min:0',
            'txt2' => 'nullable|integer|min:0',
            'txt3' => 'nullable|integer|min:0'
        ]);

        $details = [];
        $total = 0;

        for ($i = 1; $i <= 3; $i++) {
            $idakun = $request->input('idakun'.$i, 0);
            $nilai = (int) $request->input('txt'.$i, 0);

            if (!$idakun && $nilai == 0) {
                continue;
            }

            if (!$idakun || $nilai <= 0 ||
                !Akun::where('id', $idakun)->exists()) {
                throw ValidationException::withMessages([
                    'idakun'.$i => 'Pilih akun dan isi jumlah yang valid.'
                ]);
            }

            $details[] = [
                'idakun' => $idakun,
                'nilcr' => $nilai
            ];

            $total += $nilai;
        }

        if ($total <= 0) {
            return back()->withErrors([
                'total' => 'Total pengeluaran harus lebih dari 0.'
            ])->withInput();
        }

        DB::transaction(function () use ($request, $details, $total) {

            $save_kk = new KasKeluar;
            $save_kk->nokk = sprintf(
                'KK-%05d',
                (KasKeluar::max('id') ?? 0) + 1
            );
            $save_kk->tglkk = $request->tgltr;
            $save_kk->memokk = $request->memo;
            $save_kk->jmkk = $total;
            $save_kk->save();

            $savebb = new BukuBesar;
            $savebb->idtrans = $save_kk->id;
            $savebb->notran = $save_kk->nokk;
            $savebb->catatan = $request->memo;
            $savebb->jmldb = $total;
            $savebb->jmlcr = 0;
            $savebb->save();

            foreach ($details as $detail) {
                $savedet = new KasKeluarDet;
                $savedet->idkk = $save_kk->id;
                $savedet->idakun = $detail['idakun'];
                $savedet->nilcr = $detail['nilcr'];
                $savedet->save();
            }
        });

        return redirect()->route('kaskeluar.index')
            ->with('success', 'Data kas keluar berhasil disimpan.');
    }

    public function show($id)
    {
        $kk = KasKeluar::findOrFail($id);

        $detail = DB::table('kas_keluar_det')
            ->join('akun', 'akun.id', '=', 'kas_keluar_det.idakun')
            ->where('kas_keluar_det.idkk', $kk->id)
            ->select(
                'akun.kdakun',
                'akun.nmakun',
                'kas_keluar_det.nilcr'
            )
            ->get();

        return view('kaskeluar.detail', [
            'kaskeluar' => $kk,
            'kaskeluardet' => $detail
        ]);
    }

    public function destroy($id)
    {
        $kk = KasKeluar::findOrFail($id);

        DB::transaction(function () use ($kk) {

            KasKeluarDet::where('idkk', $kk->id)->delete();

            BukuBesar::where('notran', $kk->nokk)->delete();

            $kk->delete();
        });

        return redirect()->route('kaskeluar.index')
            ->with('success', 'Data kas keluar berhasil dihapus.');
    }
}
