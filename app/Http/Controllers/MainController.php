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

        // Konversi ke string JSON dengan format rapi
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);

        // Buat nama file unik
        $fileName = 'input_' . now()->format('Ymd_His') . '.json';

        // Simpan ke folder storage/app/input/
        Storage::put('input/' . $fileName, $jsonData);

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disimpan',
            'file' => $fileName
        ]);
    }

}
