<?php

namespace App\Http\Controllers;

use App\Models\Measurement;
 use Illuminate\Http\Request;
 use App\Models\CalcHistory;

class CalcController extends Controller
{

    public function save(Request $req)
    {
        CalcHistory::create([
            'type'        => $req->type,
            'input_data'  => $req->input_data,
            'output_data' => $req->output_data,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function history()
{
    $history = CalcHistory::latest()->get();
    $measurements = Measurement::latest()->get();

    return view('kalkulator.history', [
        'history' => $history,
        'measurements' => $measurements
    ]);
}

    public function destroy($id)
    {
        $m = CalcHistory::findOrFail($id);
        $m->delete();

        return back()->with('success', 'Data berhasil dihapus!');
    }
}
