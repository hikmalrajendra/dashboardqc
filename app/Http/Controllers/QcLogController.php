<?php

namespace App\Http\Controllers;

use App\Models\QcLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QcLogController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $logs = QcLog::whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalSample = $logs->count();
        $passed = $logs->where('status', 'PASSED')->count();
        $rejected = $logs->where('status', 'REJECTED')->count();
        
        $operator = 'Fenamut (Shift 1)';
        
        return view('qc-logbook', compact('logs', 'totalSample', 'passed', 'rejected', 'operator'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'batch_id' => 'required|string',
                'kecerahan' => 'required|numeric|min:0|max:100',
                'kekuatan_tarik' => 'required|numeric|min:0',
                'kadar_air' => 'required|numeric|min:0|max:100',
                'operator' => 'required|string'
            ]);

            // Tentukan status berdasarkan kriteria
            $status = 'PASSED';
            if ($validated['kecerahan'] < 90 || 
                $validated['kekuatan_tarik'] < 15 || 
                $validated['kadar_air'] < 4 || 
                $validated['kadar_air'] > 7) {
                $status = 'REJECTED';
            }

            $validated['status'] = $status;

            $qcLog = QcLog::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data Tersimpan: QC ' . $status,
                'data' => $qcLog
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getLogs()
    {
        $today = Carbon::today();
        
        $logs = QcLog::whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $totalSample = $logs->count();
        $passed = $logs->where('status', 'PASSED')->count();
        $rejected = $logs->where('status', 'REJECTED')->count();
        
        return response()->json([
            'logs' => $logs,
            'stats' => [
                'total' => $totalSample,
                'passed' => $passed,
                'rejected' => $rejected
            ]
        ]);
    }
}