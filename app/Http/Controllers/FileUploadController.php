<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use Illuminate\Http\Request;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,json|max:2048',
        ]);

        $file = $request->file('file');
        $ext = $file->getClientOriginalExtension();
        $path = $file->getRealPath();

        // Parsing file
        if ($ext === 'json') {
            $data = json_decode(file_get_contents($path), true);
        } else {
            $data = array_map('str_getcsv', file($path));
            $headers = array_shift($data);
            $data = array_map(fn($row) => array_combine($headers, $row), $data);
        }

        // Proses data jadi float
        $processed = collect($data)->map(fn($item) => [
            'angle' => floatval($item['angle'] ?? $item['theta'] ?? 0),
            'gain_dB' => floatval($item['gain_dB'] ?? $item['gain'] ?? 0)
        ]);

        $maxGain = $processed->max('gain_dB');
        $minGain = $processed->min('gain_dB');

        // Simpan ke database
        $calculation = Calculation::create([
            'user_id' => auth()->id(),
            'data' => $processed,
            'max_gain' => $maxGain,
            'min_gain' => $minGain,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupload dan disimpan.',
            'record' => $calculation
        ]);
    }

    public function history()
    {
        $user = auth()->user();
        $histories = $user->calculations()->latest()->get();

        return response()->json([
            'user' => $user->name,
            'records' => $histories
        ]);
    }
}
