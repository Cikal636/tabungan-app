<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::orderBy('tanggal','desc')->get();

        $totalPemasukan = Transaksi::where(
            'jenis',
            'pemasukan'
        )->sum('nominal');

        $totalPengeluaran = Transaksi::where(
            'jenis',
            'pengeluaran'
        )->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('dashboard', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
    }

    public function store(Request $request)
    {
        Transaksi::create([
            'jenis'=>$request->jenis,
            'nominal'=>$request->nominal,
            'tanggal'=>$request->tanggal,
            'keterangan'=>$request->keterangan
        ]);

        return redirect('/');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        return response()->json($transaksi);
    }

    public function update(Request $request,$id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'jenis'=>$request->jenis,
            'nominal'=>$request->nominal,
            'tanggal'=>$request->tanggal,
            'keterangan'=>$request->keterangan
        ]);

        return redirect('/')
        ->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();

        return redirect('/')
        ->with('success','Data berhasil dihapus');
    }
}