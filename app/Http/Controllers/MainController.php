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

        // Ambil id_player pertama
        $idPlayer = $data['player'][0]['id_player'] ?? 'unknown_player';

        // Konversi ke string JSON dengan format rapi
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);

        // Buat folder per player
        $folderPath = 'input/' . $idPlayer;

        // Pastikan folder ada
        if (!Storage::exists($folderPath)) {
            Storage::makeDirectory($folderPath);
        }

        // Nama file dengan timestamp supaya unik
        $fileName = 'upload_' . now()->format('Ymd_His') . '.json';

        // Simpan file di folder player
        Storage::put($folderPath . '/' . $fileName, $jsonData);

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disimpan',
            'file' => $folderPath . '/' . $fileName
        ]);
    }
}
