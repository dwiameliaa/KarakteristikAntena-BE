<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Measurement;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class MeasurementController extends Controller
{
    public function index()
    {
        return view('measurements.index');
    }

    public function create()
    {
        return view('measurements.create');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads');

        // Baca Excel
        $collection = Excel::toCollection(new class implements \Maatwebsite\Excel\Concerns\ToCollection {
            public function collection(\Illuminate\Support\Collection $rows)
            {
            }
        }, $file)->first();

        $rows = [];

        foreach ($collection as $r) {
            // Gunakan header kolom
            $angle = is_numeric($r['Sudut'] ?? null) ? floatval($r['Sudut']) : null;
            $gain = is_numeric($r['Intensitas'] ?? null) ? floatval($r['Intensitas']) : null;

            if ($angle !== null && $gain !== null) {
                $rows[] = ['angle' => $angle, 'gain' => $gain];
            }
        }

        // Debug sebelum simpan
        if (empty($rows)) {
            return back()->with('error', 'Excel tidak memiliki data valid!');
        }

        // Simpan ke database
        $measurement = Measurement::create([
            'filename' => basename($path),
            'data' => $rows
        ]);

        return redirect()->route('measurements.show', $measurement->id);
    }

    public function show($id)
    {
        $measurement = Measurement::findOrFail($id);

        return view('measurements.show', compact('measurement'));
    }

    public function api($id)
    {
        $measurement = Measurement::findOrFail($id);

        return [
            'sudut' => json_decode($measurement->sudut) ?? [],
            'gain' => json_decode($measurement->gain) ?? [],
        ];

    }

    public function history()
    {
        $measurements = Measurement::orderBy('created_at', 'desc')->get();
        return view('measurements.history', compact('measurements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'filename' => 'required',
            'sudut' => 'required|array',
            'gain' => 'required|array',
        ]);

        $m = Measurement::create([
            'filename' => $request->filename,
            'sudut' => json_encode($request->sudut),
            'gain' => json_encode($request->gain),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $m
        ]);
    }

    public function destroy($id)
    {
        $m = Measurement::findOrFail($id);
        $m->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
