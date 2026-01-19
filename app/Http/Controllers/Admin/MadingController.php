<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MadingController extends Controller
{
    
    public function index()
    {
        $madings = Mading::with('user')->latest()->paginate(10);
        return view('admin.mading.index', compact('madings'));
    }


    public function create()
    {
        return view('admin.mading.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published,archived',
        ]);

        $data = $request->only(['judul', 'konten', 'status']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mading', 'public');
        }

        if ($request->status === 'published') {
            $data['published_at'] = now();
        }

        Mading::create($data);

        return redirect()->route('admin.mading.index')->with('success', 'Mading berhasil ditambahkan.');
    }

   
    public function show(Mading $mading)
    {
        return view('admin.mading.show', compact('mading'));
    }

  
    public function edit(Mading $mading)
    {
        return view('admin.mading.edit', compact('mading'));
    }

   
    public function update(Request $request, Mading $mading)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published,archived',
        ]);

        $data = $request->only(['judul', 'konten', 'status']);

        if ($request->hasFile('gambar')) {
            if ($mading->gambar) {
                Storage::disk('public')->delete($mading->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('mading', 'public');
        }

        if ($request->status === 'published' && !$mading->published_at) {
            $data['published_at'] = now();
        }

        if ($request->status !== 'published') {
            $data['published_at'] = null;
        }

        $mading->update($data);

        return redirect()->route('admin.mading.index')->with('success', 'Mading berhasil diperbarui.');
    }

    public function destroy(Mading $mading)
    {
        if ($mading->gambar) {
            Storage::disk('public')->delete($mading->gambar);
        }

        $mading->delete();

        return redirect()->route('admin.mading.index')->with('success', 'Mading berhasil dihapus.');
    }
    
}