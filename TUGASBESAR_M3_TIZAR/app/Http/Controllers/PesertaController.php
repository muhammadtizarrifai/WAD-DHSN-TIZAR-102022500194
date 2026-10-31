<?php


namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $pesertas = Peserta::all();
        return view('peserta.index', compact('pesertas'));
    }

    public function create()
    {
        return view('peserta.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'institution' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'event_name' => 'required',
        ]);

        Peserta::create($request->all());

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil ditambahkan!');
    }

    // Menampilkan halaman Edit
   public function edit(Peserta $peserta)
{
    $pesertas = Peserta::all();
    return view('peserta.index', compact('peserta', 'pesertas'));
}
    // Memproses Update Data
    public function update(Request $request, Peserta $peserta)
    {
        $request->validate([
            'name' => 'required',
            'institution' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'event_name' => 'required',
        ]);

        $peserta->update($request->all());

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil diperbarui!');
    }

    // Menghapus Data
    public function destroy (Peserta $peserta)
    {
        $peserta->delete();

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil dihapus!');
    }
}