<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\BukuBesar;

class BukubesarController extends Controller
{
    public function index()
    {
        $bb = BukuBesar::orderBy('created_at', 'DESC')->get();

        foreach ($bb as $data) {

            if (str_starts_with($data->notran, 'KK-')) {

                $data->tgltran = DB::table('kas_keluar')
                    ->where('nokk', $data->notran)
                    ->value('tglkk');

            } elseif (str_starts_with($data->notran, 'KM-')) {

                $data->tgltran = DB::table('kas_masuk')
                    ->where('nokm', $data->notran)
                    ->value('tglkm');

            }
        }

        return view('bukubesar.bukubesar', [
            'bukubesar' => $bb
        ]);
    }
}
