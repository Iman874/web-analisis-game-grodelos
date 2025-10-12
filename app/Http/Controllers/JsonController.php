<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\player;
use App\Models\login;
use App\Models\level;
use App\Models\progress;
use App\Models\kesalahan_play;
use App\Models\main;
use App\Models\pause;
use App\Models\player_level_history;
use App\Models\main_pause;
use App\Models\progress_main;
use App\Models\complete_play;
use App\Models\player_data_timestamp;

class JsonController extends Controller
{
    public function sync(Request $request)
    {
        $type = $request->input('type', 'all');
        $dir = storage_path('app/private/input/');
        $files = glob($dir . '*.json');

        // Debug: tampilkan file yang ditemukan
        if (empty($files)) {
            return response()->json(['status' => 'error', 'message' => 'No JSON files found in ' . $dir], 404);
        }

        foreach ($files as $jsonPath) {
            $jsonData = json_decode(file_get_contents($jsonPath), true);
            if (!$jsonData) continue;

            $idPlayer = $jsonData['player'][0]['id_player'] ?? null;
            if (!$idPlayer) continue;

            // Cari waktu terakhir dari main dan login
            $maxMain = null;
            foreach ($jsonData['waktu_bermain'] ?? [] as $main) {
                if (!empty($main['waktu_berakhir'])) {
                    $waktu = preg_replace('/^(\d{4}-\d{2}-\d{2})-(\d{2})\.(\d{2})\.(\d{2})$/', '$1 $2:$3:$4', $main['waktu_berakhir']);
                    if ($waktu && ($maxMain === null || $waktu > $maxMain)) {
                        $maxMain = $waktu;
                    }
                }
            }
            $maxLogin = null;
            foreach ($jsonData['login'] ?? [] as $login) {
                if (!empty($login['tanggal_login'])) {
                    $waktu = preg_replace('/^(\d{4}-\d{2}-\d{2})-(\d{2})\.(\d{2})\.(\d{2})$/', '$1 $2:$3:$4', $login['tanggal_login']);
                    if ($waktu && ($maxLogin === null || $waktu > $maxLogin)) {
                        $maxLogin = $waktu;
                    }
                }
            }
            // Jika tidak ada data waktu, gunakan waktu sekarang (format timestamp)
            $lastUploadedAt = $maxMain;
            if ($maxLogin && (!$maxMain || $maxLogin > $maxMain)) {
                $lastUploadedAt = $maxLogin;
            }
            if (!$lastUploadedAt) {
                $lastUploadedAt = now()->format('Y-m-d H:i:s');
            }

            $timestampRow = player_data_timestamp::where('id_player', $idPlayer)->first();
            $needUpdate = false;
            if (!$timestampRow || $timestampRow->last_uploaded_at != $lastUploadedAt) {
                $needUpdate = true;
                player_data_timestamp::updateOrCreate(
                    ['id_player' => $idPlayer],
                    ['last_uploaded_at' => $lastUploadedAt]
                );
            }

            if ($needUpdate) {
                $this->convertJsonToDatabaseNoDuplicate($jsonData);
            }
        }

        // Ambil data dari database sesuai permintaan
        if ($type == 'player') {
            $result = ['player' => player::all()];
        } else if ($type == 'main') {
            $result = ['main' => main::all()];
        } else if ($type == 'login') {
            $result = ['login' => login::all()];
        } else if ($type == 'level') {
            $result = ['level' => level::all()];
        } else if ($type == 'progress') {
            $result = ['progress' => progress::all()];
        } else if ($type == 'kesalahan_play') {
            $result = ['kesalahan_play' => kesalahan_play::all()];
        } else if ($type == 'pause') {
            $result = ['pause' => pause::all()];
        } else if ($type == 'player_level_history') {
            $result = ['player_level_history' => player_level_history::all()];
        } else if ($type == 'main_pause') {
            $result = ['main_pause' => main_pause::all()];
        } else if ($type == 'progress_main') {
            $result = ['progress_main' => progress_main::all()];
        } else if ($type == 'complete_play') {
            $result = ['complete_play' => complete_play::all()];
        } else {
            $result = [
                'player' => player::all(),
                'login' => login::all(),
                'level' => level::all(),
                'progress' => progress::all(),
                'kesalahan_play' => kesalahan_play::all(),
                'main' => main::all(),
                'pause' => pause::all(),
                'player_level_history' => player_level_history::all(),
                'main_pause' => main_pause::all(),
                'progress_main' => progress_main::all(),
                'complete_play' => complete_play::all(),
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $result
        ]);
    }

    public function syncIngore(Request $request)
    {
        $type = $request->input('type', 'all');
        $dir = storage_path('app/private/input/');
        $files = glob($dir . '*.json');

        if (empty($files)) {
            return response()->json(['status' => 'error', 'message' => 'No JSON files found in ' . $dir], 404);
        }

        foreach ($files as $jsonPath) {
            $jsonData = json_decode(file_get_contents($jsonPath), true);
            if (!$jsonData) continue;
            $this->convertJsonToDatabaseUpsert($jsonData);
        }

        // Ambil data dari database sesuai permintaan
        if ($type == 'player') {
            $result = ['player' => player::all()];
        } else if ($type == 'main') {
            $result = ['main' => main::all()];
        } else if ($type == 'login') {
            $result = ['login' => login::all()];
        } else if ($type == 'level') {
            $result = ['level' => level::all()];
        } else if ($type == 'progress') {
            $result = ['progress' => progress::all()];
        } else if ($type == 'kesalahan_play') {
            $result = ['kesalahan_play' => kesalahan_play::all()];
        } else if ($type == 'pause') {
            $result = ['pause' => pause::all()];
        } else if ($type == 'player_level_history') {
            $result = ['player_level_history' => player_level_history::all()];
        } else if ($type == 'main_pause') {
            $result = ['main_pause' => main_pause::all()];
        } else if ($type == 'progress_main') {
            $result = ['progress_main' => progress_main::all()];
        } else if ($type == 'complete_play') {
            $result = ['complete_play' => complete_play::all()];
        } else {
            $result = [
                'player' => player::all(),
                'login' => login::all(),
                'level' => level::all(),
                'progress' => progress::all(),
                'kesalahan_play' => kesalahan_play::all(),
                'main' => main::all(),
                'pause' => pause::all(),
                'player_level_history' => player_level_history::all(),
                'main_pause' => main_pause::all(),
                'progress_main' => progress_main::all(),
                'complete_play' => complete_play::all(),
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $result
        ]);
    }

    // Helper untuk konversi JSON ke database, hanya insert data yang id-nya belum ada
    private function convertJsonToDatabaseNoDuplicate($jsonData)
    {
        $convertDate = function($date) {
            if (!$date) return null;
            return preg_replace('/^(\d{4}-\d{2}-\d{2})-(\d{2})\.(\d{2})\.(\d{2})$/', '$1 $2:$3:$4', $date);
        };

        // PLAYER
        foreach ($jsonData['player'] ?? [] as $item) {
            if (!player::where('id_player', $item['id_player'])->exists()) {
                player::create([
                    'id_player' => $item['id_player'],
                    'nama_player' => $item['nama_player'] ?? '',
                    'jenis_kelamin' => $item['jenis_kelamin'] ?? '',
                    'instansi_sekolah' => $item['instansi_sekolah'] ?? null
                ]);
            }
        }

        // LEVEL
        foreach ($jsonData['level'] ?? [] as $item) {
            if (!level::where('id_level', $item['id_level'])->exists()) {
                level::create([
                    'id_level' => $item['id_level'],
                    'nama_level' => $item['nama_level'] ?? '',
                    'total_koin' => $item['total_koin'] ?? 0,
                    'status_level' => $item['status_level'] ?? 0
                ]);
            }
        }

        // LOGIN
        foreach ($jsonData['login'] ?? [] as $item) {
            $idLogin = $item['id_login'] ?? null;
            if (!$idLogin) continue;
            if (!login::where('id_login', $idLogin)->exists()) {
                login::create([
                    'id_login' => $idLogin,
                    'id_player' => $item['fk_nama_player'] ?? '',
                    'tanggal_login' => $convertDate($item['tanggal_login'] ?? null)
                ]);
            }
        }

        // PROGRESS
        foreach ($jsonData['progress'] ?? [] as $item) {
            if (!progress::where('id_progress', $item['id_progress'])->exists()) {
                progress::create([
                    'id_progress' => $item['id_progress'],
                    'fk_id_level' => $item['fk_id_level'] ?? '',
                    'nama_progress' => $item['nama_progress'] ?? '',
                    'jumlah_hadiah_koin' => $item['jumlah_hadiah_koin'] ?? 0,
                    'is_main' => $item['is_main'] ?? false
                ]);
            }
        }

        // KESALAHAN PLAY
        foreach ($jsonData['kesalahan_play'] ?? [] as $item) {
            $idKesalahan = $item['id_kesalahan'] ?? null;
            $idProgress = $item['fk_id_progress'] ?? null;
            if (!$idKesalahan || !$idProgress) continue;
            if (!kesalahan_play::where('id_kesalahan', $idKesalahan)->exists()) {
                kesalahan_play::create([
                    'id_kesalahan' => (string)$idKesalahan,
                    'id_progress' => (string)$idProgress,
                    'tipe_kesalahan' => $item['tipe_kesalahan'] ?? '',
                    'jumlah_kesalahan' => $item['jumlah_kesalahan'] ?? 0
                ]);
            }
        }

        // MAIN
        $mainIds = [];
        foreach ($jsonData['waktu_bermain'] ?? [] as $idx => $item) {
            // Pastikan id_main diambil dengan benar dan tidak null/kosong
            $idMain = isset($item['id_main']) ? (string)$item['id_main'] : '';
            // Pastikan id_main tidak kosong dan tidak null
            if ($idMain === '' || $idMain === null) {
                // Debug log jika ingin tahu kasus error
                // \Log::warning('Data waktu_bermain tanpa id_main', $item);
                continue;
            }
            if (!main::where('id_main', $idMain)->exists()) {
                main::create([
                    'id_main' => $idMain,
                    'waktu_mulai' => $convertDate($item['waktu_mulai'] ?? null),
                    'waktu_berakhir' => $convertDate($item['waktu_berakhir'] ?? null)
                ]);
            }
            $mainIds[$idMain] = true;
        }

        // MAIN PAUSE
        foreach ($jsonData['main_pause'] ?? [] as $item) {
            $idMain = $item['fk_id_main'] ?? null;
            if (!$idMain || !isset($mainIds[$idMain])) continue;
            if (!main_pause::where('id_main_pause', $item['id_main_pause'])->exists()) {
                main_pause::create([
                    'id_main_pause' => $item['id_main_pause'],
                    'id_main' => $idMain,
                    'id_pause' => $item['fk_id_pause'] ?? null
                ]);
            }
        }

        // PROGRESS MAIN
        foreach ($jsonData['progress_main'] ?? [] as $item) {
            $idMain = $item['fk_id_main'] ?? null;
            if (!$idMain || !isset($mainIds[$idMain])) continue;
            $idProgressMain = $item['id_progress_main'] ?? null;
            if (!$idProgressMain) continue;
            if (!progress_main::where('id_progress_main', $idProgressMain)->exists()) {
                progress_main::create([
                    'id_progress_main' => $idProgressMain,
                    'id_progress' => $item['fk_id_progress'] ?? '',
                    'id_login' => $item['fk_id_login'] ?? null,
                    'id_main' => $idMain,
                    'status_penyelesaian' => $item['status_penyelesaian'] ?? 0
                ]);
            }
        }

        // PLAYER LEVEL HISTORY
        foreach ($jsonData['player_history'] ?? [] as $item) {
            $idHistory = $item['id_history'] ?? null;
            if (!$idHistory) continue;
            if (!player_level_history::where('id_history', $idHistory)->exists()) {
                player_level_history::create([
                    'id_history' => $idHistory,
                    'fk_id_level' => $item['fk_id_level'] ?? '',
                    'fk_nama_player' => $item['fk_nama_player'] ?? ''
                ]);
            }
        }

        // COMPLETE PLAY
        foreach ($jsonData['complete_play'] ?? [] as $item) {
            $idComplete = $item['id_complete_level'] ?? null;
            if (!$idComplete) continue;
            if (!complete_play::where('id_complete_play', $idComplete)->exists()) {
                complete_play::create([
                    'id_complete_play' => $idComplete,
                    'id_level' => $item['fk_id_level'] ?? '',
                    'id_login' => $item['fk_id_login'] ?? null,
                    'nama_player' => $item['fk_nama_player'] ?? '',
                    'waktu_penyelesaian' => $convertDate($item['waktu_penyelesaian'] ?? null)
                ]);
            }
        }
    }

    // Helper untuk upsert (update or insert) data dari JSON ke database
    private function convertJsonToDatabaseUpsert($jsonData)
    {
        $convertDate = function($date) {
            if (!$date) return null;
            return preg_replace('/^(\d{4}-\d{2}-\d{2})-(\d{2})\.(\d{2})\.(\d{2})$/', '$1 $2:$3:$4', $date);
        };

        // PLAYER
        foreach ($jsonData['player'] ?? [] as $item) {
            player::updateOrCreate(
                ['id_player' => $item['id_player']],
                [
                    'nama_player' => $item['nama_player'] ?? '',
                    'jenis_kelamin' => $item['jenis_kelamin'] ?? '',
                    'instansi_sekolah' => $item['instansi_sekolah'] ?? null
                ]
            );
        }

        // LEVEL
        foreach ($jsonData['level'] ?? [] as $item) {
            level::updateOrCreate(
                ['id_level' => $item['id_level']],
                [
                    'nama_level' => $item['nama_level'] ?? '',
                    'total_koin' => $item['total_koin'] ?? 0,
                    'status_level' => $item['status_level'] ?? 0
                ]
            );
        }

        // LOGIN
        foreach ($jsonData['login'] ?? [] as $item) {
            $idLogin = $item['id_login'] ?? null;
            if (!$idLogin) continue;
            login::updateOrCreate(
                ['id_login' => $idLogin],
                [
                    'id_player' => $item['fk_nama_player'] ?? '',
                    'tanggal_login' => $convertDate($item['tanggal_login'] ?? null)
                ]
            );
        }

        // PROGRESS
        foreach ($jsonData['progress'] ?? [] as $item) {
            progress::updateOrCreate(
                ['id_progress' => $item['id_progress']],
                [
                    'fk_id_level' => $item['fk_id_level'] ?? '',
                    'nama_progress' => $item['nama_progress'] ?? '',
                    'jumlah_hadiah_koin' => $item['jumlah_hadiah_koin'] ?? 0,
                    'is_main' => $item['is_main'] ?? false
                ]
            );
        }

        // KESALAHAN PLAY
        foreach ($jsonData['kesalahan_play'] ?? [] as $item) {
            $idKesalahan = $item['id_kesalahan'] ?? null;
            $idProgress = $item['fk_id_progress'] ?? null;
            if (!$idKesalahan || !$idProgress) continue;
            kesalahan_play::updateOrCreate(
                ['id_kesalahan' => (string)$idKesalahan],
                [
                    'id_progress' => (string)$idProgress,
                    'tipe_kesalahan' => $item['tipe_kesalahan'] ?? '',
                    'jumlah_kesalahan' => $item['jumlah_kesalahan'] ?? 0
                ]
            );
        }

        // MAIN
        $mainIds = [];
        foreach ($jsonData['waktu_bermain'] ?? [] as $idx => $item) {
            $idMain = isset($item['id_main']) ? (string)$item['id_main'] : '';
            if ($idMain === '' || $idMain === null) continue;
            main::updateOrCreate(
                ['id_main' => $idMain],
                [
                    'waktu_mulai' => $convertDate($item['waktu_mulai'] ?? null),
                    'waktu_berakhir' => $convertDate($item['waktu_berakhir'] ?? null)
                ]
            );
            $mainIds[$idMain] = true;
        }

        // MAIN PAUSE
        foreach ($jsonData['main_pause'] ?? [] as $item) {
            $idMain = $item['fk_id_main'] ?? null;
            if (!$idMain || !isset($mainIds[$idMain])) continue;
            main_pause::updateOrCreate(
                ['id_main_pause' => $item['id_main_pause']],
                [
                    'id_main' => $idMain,
                    'id_pause' => $item['fk_id_pause'] ?? null
                ]
            );
        }

        // PROGRESS MAIN
        foreach ($jsonData['progress_main'] ?? [] as $item) {
            $idMain = $item['fk_id_main'] ?? null;
            if (!$idMain || !isset($mainIds[$idMain])) continue;
            $idProgressMain = $item['id_progress_main'] ?? null;
            if (!$idProgressMain) continue;
            progress_main::updateOrCreate(
                ['id_progress_main' => $idProgressMain],
                [
                    'id_progress' => $item['fk_id_progress'] ?? '',
                    'id_login' => $item['fk_id_login'] ?? null,
                    'id_main' => $idMain,
                    'status_penyelesaian' => $item['status_penyelesaian'] ?? 0
                ]
            );
        }

        // PLAYER LEVEL HISTORY
        foreach ($jsonData['player_history'] ?? [] as $item) {
            $idHistory = $item['id_history'] ?? null;
            if (!$idHistory) continue;
            player_level_history::updateOrCreate(
                ['id_history' => $idHistory],
                [
                    'fk_id_level' => $item['fk_id_level'] ?? '',
                    'fk_nama_player' => $item['fk_nama_player'] ?? ''
                ]
            );
        }

        // COMPLETE PLAY
        foreach ($jsonData['complete_play'] ?? [] as $item) {
            $idComplete = $item['id_complete_level'] ?? null;
            if (!$idComplete) continue;
            complete_play::updateOrCreate(
                ['id_complete_play' => $idComplete],
                [
                    'id_level' => $item['fk_id_level'] ?? '',
                    'id_login' => $item['fk_id_login'] ?? null,
                    'nama_player' => $item['fk_nama_player'] ?? '',
                    'waktu_penyelesaian' => $convertDate($item['waktu_penyelesaian'] ?? null)
                ]
            );
        }
    }
}
