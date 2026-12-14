<?php

namespace App\Http\Controllers;

use App\Models\Perabot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerabotController extends Controller
{
    public function beranda()
    {
        $totalPerabot = Perabot::count();
        $featuredPerabots = Perabot::orderBy('id_perabot')->take(3)->get();

        return view('beranda', compact('totalPerabot', 'featuredPerabots'));
    }

    public function katalog(Request $request)
    {
        $query = Perabot::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_perabot', 'like', "%{$search}%")
                    ->orWhere('bahan', 'like', "%{$search}%")
                    ->orWhere('ukuran', 'like', "%{$search}%")
                    ->orWhere('id_perabot', 'like', "%{$search}%");
            });
        }

        $perabots = $query->orderBy('id_perabot')->paginate(3)->withQueryString();

        return view('koleksi.index', compact('perabots'));
    }

    public function index()
    {
        $perabots = Perabot::orderBy('id_perabot')->get();

        return view('admin.perabot.index', compact('perabots'));
    }

    public function create()
    {
        return view('admin.perabot.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_perabot'   => ['required', 'string', 'max:50', 'unique:perabots,id_perabot'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_perabot' => ['required', 'string', 'max:150'],
            'bahan'        => ['required', 'string', 'max:150'],
            'ukuran'       => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'integer', 'min:0'],
        ], [
            'id_perabot.required'   => 'ID Perabot wajib diisi.',
            'id_perabot.unique'     => 'ID Perabot sudah terdaftar, gunakan ID lain.',
            'gambar.image'          => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'          => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'            => 'Ukuran gambar maksimal 2 MB.',
            'nama_perabot.required' => 'Nama Perabot wajib diisi.',
            'bahan.required'        => 'Bahan perabot wajib diisi.',
            'ukuran.required'       => 'Ukuran perabot wajib diisi.',
            'harga.required'        => 'Harga perabot wajib diisi.',
            'harga.integer'         => 'Harga harus berupa angka bulat.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('perabot', 'public');
        }

        Perabot::create($validated);

        return redirect()->route('perabot.index')
            ->with('success', 'Data perabot berhasil ditambahkan.');
    }

    public function edit(Perabot $perabot)
    {
        return view('admin.perabot.edit', compact('perabot'));
    }

    public function update(Request $request, Perabot $perabot)
    {
        $validated = $request->validate([
            'id_perabot'   => ['required', 'string', 'max:50', 'unique:perabots,id_perabot,' . $perabot->id],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_perabot' => ['required', 'string', 'max:150'],
            'bahan'        => ['required', 'string', 'max:150'],
            'ukuran'       => ['required', 'string', 'max:100'],
            'harga'        => ['required', 'integer', 'min:0'],
        ], [
            'id_perabot.required'   => 'ID Perabot wajib diisi.',
            'id_perabot.unique'     => 'ID Perabot sudah digunakan data lain.',
            'gambar.image'          => 'File yang diunggah harus berupa gambar.',
            'gambar.max'            => 'Ukuran gambar maksimal 2 MB.',
            'nama_perabot.required' => 'Nama Perabot wajib diisi.',
            'bahan.required'        => 'Bahan perabot wajib diisi.',
            'ukuran.required'       => 'Ukuran perabot wajib diisi.',
            'harga.required'        => 'Harga perabot wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($perabot->gambar && Storage::disk('public')->exists($perabot->gambar)) {
                Storage::disk('public')->delete($perabot->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('perabot', 'public');
        }

        $perabot->update($validated);

        return redirect()->route('perabot.index')
            ->with('success', 'Data perabot berhasil diperbarui.');
    }

    public function destroy(Perabot $perabot)
    {
        if ($perabot->gambar && Storage::disk('public')->exists($perabot->gambar)) {
            Storage::disk('public')->delete($perabot->gambar);
        }

        $perabot->delete();

        return redirect()->route('perabot.index')
            ->with('success', 'Data perabot berhasil dihapus.');
    }

    public function exportPdf()
    {
        $perabots = Perabot::orderBy('id_perabot')->get();
        $pdf = Pdf::loadView('admin.perabot.pdf', compact('perabots'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Data_Perabot_251011700252.pdf');
    }

    public function exportSinglePdf(Perabot $perabot)
    {
        $pdf = Pdf::loadView('admin.perabot.pdf-single', compact('perabot'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Detail_Perabot_' . $perabot->id_perabot . '_251011700252.pdf');
    }
}