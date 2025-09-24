<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Aduan::latest();

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan jenis aduan
        if ($request->has('jenis_aduan') && $request->jenis_aduan != '') {
            $query->where('jenis_aduan', $request->jenis_aduan);
        }

        // Search berdasarkan nama atau NIK
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        $aduan = $query->paginate(15);

        return view('admin.aduan.index', compact('aduan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.aduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'required|string',
            'jenis_aduan' => 'required|string',
            'isi_aduan' => 'required|string',
            'lokasi_kejadian' => 'string',
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string',
            'lampiran_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'nomor_aduan' => 'nullable|string|max:255',
        ]);

        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('lampiran_pendukung')) {
            $data['lampiran_pendukung'] = $request->file('lampiran_pendukung')->store('lampiran_pendukung', 'public');
        }

        // Set tanggal selesai jika status selesai
        if ($request->status == 'selesai') {
            $data['tanggal_selesai'] = now();
        }

        Aduan::create($data);

        return redirect()->route('admin.aduan.index')
                        ->with('success', 'aduan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aduan $aduan)
    {
        return view('admin.aduan.show', compact('aduan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aduan $aduan)
    {
        return view('admin.aduan_online.edit', compact('aduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aduan $aduan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'required|string',
            'jenis_aduan' => 'required|string',
            'isi_aduan' => 'required|string',
            'lokasi_kejadian' => 'string',
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string',
            'lampiran_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'nomor_aduan' => 'nullable|string|max:255',
        ]);

        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('lampiran_pendukung')) {
            // Delete old file if exists
            if ($aduan->lampiran_pendukung && Storage::disk('public')->exists($aduan->lampiran_pendukung)) {
                Storage::disk('public')->delete($aduan->lampiran_pendukung);
            }
            $data['lampiran_pendukung'] = $request->file('lampiran_pendukung')->store('lampiran_pendukung', 'public');
        }

        // Set tanggal selesai jika status berubah ke selesai
        if ($request->status == 'selesai' && $aduan->status != 'selesai') {
            $data['tanggal_selesai'] = now();
        }

        // Reset tanggal selesai jika status bukan selesai
        if ($request->status != 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        $aduan->update($data);

        return redirect()->route('admin.aduan.index')
                        ->with('success', 'aduan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aduan $aduan)
    {
        // Delete file if exists
        if ($aduan->lampiran_pendukung && Storage::disk('public')->exists($aduan->lampiran_pendukung)) {
            Storage::disk('public')->delete($aduan->lampiran_pendukung);
        }

        $aduan->delete();

        return redirect()->route('admin.aduan.index')
                        ->with('success', 'aduan berhasil dihapus.');
    }

    /**
     * Update status aduan
     */
    public function updateStatus(Request $request, Aduan $aduan)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string',
            'nomor_aduan' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['status', 'catatan_admin', 'nomor_aduan']);

        // Set tanggal selesai jika status berubah ke selesai
        if ($request->status == 'selesai' && $aduan->status != 'selesai') {
            $data['tanggal_selesai'] = now();
        }

        // Reset tanggal selesai jika status bukan selesai
        if ($request->status != 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        $aduan->update($data);

        return redirect()->back()->with('success', 'Status aduan berhasil diperbarui.');
    }
}
