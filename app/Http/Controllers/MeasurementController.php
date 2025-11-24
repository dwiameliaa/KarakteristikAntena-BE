<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Measurement;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class MeasurementController extends Controller
{
    public function index() {
        return view('measurements.index');
    }

    // 🚀 Tambahkan method ini!
    public function create() {
        return view('measurements.create');
    }

    public function upload(Request $request) {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        $file = $request->file('file');
        $path = $file->store('uploads');

        $collection = Excel::toCollection(null, $file)->first();

        $rows = [];
        foreach ($collection as $r) {
            $angle = is_numeric($r[0]) ? floatval($r[0]) : null;
            $gain  = is_numeric($r[1]) ? floatval($r[1]) : null;

            if ($angle !== null && $gain !== null) {
                $rows[] = ['angle' => $angle, 'gain' => $gain];
            }
        }

        $measurement = Measurement::create([
            'filename' => basename($path),
            'data' => $rows
        ]);

        return redirect()->route('measurements.show', $measurement->id);
    }

    public function show(Measurement $measurement) {
        return view('measurements.show', ['measurement' => $measurement]);
    }

    public function apiData(Measurement $measurement) {
        return response()->json($measurement->data);
    }
}
