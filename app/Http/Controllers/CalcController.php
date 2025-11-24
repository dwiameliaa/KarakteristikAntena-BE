<?php

namespace App\Http\Controllers;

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

        return view('kalkulator.history', compact('history'));

    }
    
    public function clear()
    {
        CalcHistory::truncate();
        return back()->with('success', 'Riwayat berhasil dihapus!');
    }
}

