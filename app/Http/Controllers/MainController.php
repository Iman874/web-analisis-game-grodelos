<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MainController extends Controller
{
    public function store(Request $request)
    {
        // Ambil semua data JSON dari body request
        $data = $request->all();

        // Ambil id_player pertama (misal hanya 1 player)
        $idPlayer = $data['player'][0]['id_player'] ?? 'unknown_player';

        // Konversi ke string JSON dengan format rapi
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);

        // Buat nama file berdasarkan id_player
        $fileName = 'input_' . $idPlayer . '.json';

        // Simpan ke folder storage/app/input/
        Storage::put('input/' . $fileName, $jsonData);

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disimpan',
            'file' => $fileName
        ]);
    }
}
