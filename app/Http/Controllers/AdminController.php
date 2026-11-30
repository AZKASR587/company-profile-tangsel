<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tpu;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalTpu = Tpu::count();
        $totalKapasitas = Tpu::sum('kapasitas');
        return view('admin.dashboard', compact('totalTpu', 'totalKapasitas'));
    }

    public function tpuIndex()
    {
        $tpus = Tpu::latest()->get();
        return view('admin.tpu.index', compact('tpus'));
    }

    public function tpuCreate()
    {
        return view('admin.tpu.create');
    }

    public function tpuStore(Request $request)
    {
        $validated = $request->validate([
            'nama_tpu' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'luas_ha' => 'required|numeric',
            'kapasitas' => 'required|integer',
            'penanggung_jawab' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['gambar'] = 'images/' . $filename;
        }

        Tpu::create($validated);
        return redirect()->route('admin.tpu.index')->with('success', 'Data TPU berhasil ditambahkan!');
    }

    public function tpuEdit($id)
    {
        $tpu = Tpu::findOrFail($id);
        return view('admin.tpu.edit', compact('tpu'));
    }

    public function tpuUpdate(Request $request, $id)
    {
        $tpu = Tpu::findOrFail($id);

        $validated = $request->validate([
            'nama_tpu' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'luas_ha' => 'required|numeric',
            'kapasitas' => 'required|integer',
            'penanggung_jawab' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['gambar'] = 'images/' . $filename;
        }

        $tpu->update($validated);
        return redirect()->route('admin.tpu.index')->with('success', 'Data TPU berhasil diperbarui!');
    }

    public function tpuDestroy($id)
    {
        $tpu = Tpu::findOrFail($id);
        $tpu->delete();
        return redirect()->route('admin.tpu.index')->with('success', 'Data TPU berhasil dihapus!');
    }

    public function exportPdf()
    {
        $tpus = Tpu::all();
        $pdf = Pdf::loadView('admin.tpu.pdf', compact('tpus'));
        return $pdf->download('laporan-data-tpu-tangsel.pdf');
    }
}