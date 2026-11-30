<?php

namespace App\Http\Controllers;

use App\Models\Tpu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TpuController extends Controller
{
    public function index(Request $request)
    {
        $query = Tpu::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_tpu', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('penanggung_jawab', 'like', "%{$search}%");
            });
        }

        $tpus = $query->orderBy('id')->get();

        // Halaman admin (/admin/tpu) memakai view tpu.index yang ada tombol CRUD & PDF
        if ($request->is('admin*')) {
            return view('tpu.index', compact('tpus'));
        }

        // Halaman publik (/tpu) memakai view tpu.public tanpa tombol CRUD/PDF admin
        return view('tpu.public', compact('tpus'));
    }

    public function show($id)
    {
        $tpu = Tpu::findOrFail($id);

        return view('tpu.show', compact('tpu'));
    }

    public function create()
    {
        return view('tpu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tpu'         => ['required', 'string', 'max:255'],
            'lokasi'           => ['required', 'string', 'max:255'],
            'luas'             => ['required', 'numeric', 'min:0'],
            'kapasitas'        => ['required', 'integer', 'min:0'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'gambar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('tpu', 'public');
        }

        Tpu::create($validated);

        return redirect()->route('admin.tpu.index')
            ->with('success', 'Data TPU berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tpu = Tpu::findOrFail($id);

        return view('tpu.edit', compact('tpu'));
    }

    public function update(Request $request, $id)
    {
        $tpu = Tpu::findOrFail($id);

        $validated = $request->validate([
            'nama_tpu'         => ['required', 'string', 'max:255'],
            'lokasi'           => ['required', 'string', 'max:255'],
            'luas'             => ['required', 'numeric', 'min:0'],
            'kapasitas'        => ['required', 'integer', 'min:0'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'gambar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($tpu->gambar && Storage::disk('public')->exists($tpu->gambar)) {
                Storage::disk('public')->delete($tpu->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('tpu', 'public');
        }

        $tpu->update($validated);

        return redirect()->route('admin.tpu.index')
            ->with('success', 'Data TPU berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tpu = Tpu::findOrFail($id);

        if ($tpu->gambar && Storage::disk('public')->exists($tpu->gambar)) {
            Storage::disk('public')->delete($tpu->gambar);
        }

        $tpu->delete();

        return redirect()->route('admin.tpu.index')
            ->with('success', 'Data TPU berhasil dihapus.');
    }

    public function exportPdf()
    {
        $tpus = Tpu::orderBy('id')->get();

        $pdf = Pdf::loadView('tpu.pdf', compact('tpus'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-data-tpu.pdf');
    }
}