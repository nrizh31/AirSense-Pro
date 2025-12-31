<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorData;

class SensorController extends Controller
{
    // Menerima data sensor dari perangkat IoT
    public function store(Request $request)
    {
        $validated = $request->validate([
            'aqi' => 'required|numeric',
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'motion_detected' => 'required|boolean',
            'air_status' => 'required|string',
        ]);

        $data = SensorData::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $data,
        ], 201);
    }

    // Mengambil data terbaru
    public function latest()
    {
        $data = SensorData::latest()->first();

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada data',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    // Riwayat 24 jam terakhir
    public function history()
    {
        $data = SensorData::where('created_at', '>=', now()->subHours(24))
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $data->count(),
            'data' => $data,
        ]);
    }

    // Halaman dashboard web
    public function dashboard()
    {
        $latestData = SensorData::latest()->first();
        
        // Data hari ini: urut terbaru untuk tabel, batasi agar ringan
        $todayData = SensorData::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();
        
        // Jika tidak ada data hari ini, ambil data 24 jam terakhir
        if ($todayData->isEmpty()) {
            $todayData = SensorData::where('created_at', '>=', now()->subHours(24))
                ->orderBy('created_at', 'desc')
                ->take(50)
                ->get();
        }
        
        // Jika masih tidak ada, ambil 50 data terbaru
        if ($todayData->isEmpty()) {
            $todayData = SensorData::orderBy('created_at', 'desc')
                ->take(50)
                ->get();
        }
        
        // Untuk chart: urutkan kronologis
        $chartData = $todayData->sortBy('created_at')->values();

        return view('dashboard', [
            'latest' => $latestData,
            'today' => $todayData,
            'todayChart' => $chartData,
        ]);
    }
}
