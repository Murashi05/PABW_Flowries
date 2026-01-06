<?php

namespace App\Http\Controllers;

use App\Models\Bunga;
use App\Models\Filler;
use App\Models\Daun;
use App\Models\Kertas;
use Illuminate\Http\Request;

class ProductCustomController extends Controller
{

    public function indexBunga()
    {
        $bunga = Bunga::all();
        return view('Product_custom.bunga.index', compact('bunga'));
    }

    public function createBunga()
    {
        return view('Product_custom.bunga.create');
    }

    public function storeBunga(Request $request)
    {
        $validated = $request->validate([
            'nama_bunga' => 'required|string|unique:bunga,nama_bunga',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('bunga', 'public');
        }

        Bunga::create($validated);

        return redirect()->route('bunga.index')->with('success', 'Bunga berhasil ditambahkan!');
    }

    public function editBunga($id)
    {
        $bunga = Bunga::find($id);
        return view('Product_custom.bunga.edit', compact('bunga'));
    }

    public function updateBunga(Request $request, $id)
    {
        $bunga = Bunga::find($id);

        $validated = $request->validate([
            'nama_bunga' => 'required|string|unique:bunga,nama_bunga,' . $id,
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($bunga->gambar && file_exists(storage_path('app/public/' . $bunga->gambar))) {
                unlink(storage_path('app/public/' . $bunga->gambar));
            }

            $validated['gambar'] = $request->file('gambar')->store('bunga', 'public');
        }

        $bunga->update($validated);

        return redirect()->route('bunga.index')->with('success', 'Bunga berhasil diupdate!');
    }

    public function destroyBunga($id)
    {
        $bunga = Bunga::find($id);

        if ($bunga->gambar && file_exists(storage_path('app/public/' . $bunga->gambar))) {
            unlink(storage_path('app/public/' . $bunga->gambar));
        }

        $bunga->delete();

        return redirect()->route('bunga.index')->with('success', 'Bunga berhasil dihapus!');
    }


    public function indexFiller()
    {
        $filler = Filler::all();
        return view('Product_custom.filler.index', compact('filler'));
    }

    public function createFiller()
    {
        return view('Product_custom.filler.create');
    }

    public function storeFiller(Request $request)
    {
        $validated = $request->validate([
            'nama_filler' => 'required|string|unique:filler,nama_filler',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('filler', 'public');
        }

        Filler::create($validated);

        return redirect()->route('filler.index')->with('success', 'Filler berhasil ditambahkan!');
    }

    public function editFiller($id)
    {
        $filler = Filler::find($id);
        return view('Product_custom.filler.edit', compact('filler'));
    }

    public function updateFiller(Request $request, $id)
    {
        $filler = Filler::find($id);

        $validated = $request->validate([
            'nama_filler' => 'required|string|unique:filler,nama_filler,' . $id,
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($filler->gambar && file_exists(storage_path('app/public/' . $filler->gambar))) {
                unlink(storage_path('app/public/' . $filler->gambar));
            }

            $validated['gambar'] = $request->file('gambar')->store('filler', 'public');
        }

        $filler->update($validated);

        return redirect()->route('filler.index')->with('success', 'Filler berhasil diupdate!');
    }

    public function destroyFiller($id)
    {
        $filler = Filler::find($id);

        if ($filler->gambar && file_exists(storage_path('app/public/' . $filler->gambar))) {
            unlink(storage_path('app/public/' . $filler->gambar));
        }

        $filler->delete();

        return redirect()->route('filler.index')->with('success', 'Filler berhasil dihapus!');
    }


    public function indexDaun()
    {
        $daun = Daun::all();
        return view('Product_custom.daun.index', compact('daun'));
    }

    public function createDaun()
    {
        return view('Product_custom.daun.create');
    }

    public function storeDaun(Request $request)
    {
        $validated = $request->validate([
            'nama_daun' => 'required|string|unique:daun,nama_daun',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('daun', 'public');
        }

        Daun::create($validated);

        return redirect()->route('daun.index')->with('success', 'Daun berhasil ditambahkan!');
    }

    public function editDaun($id)
    {
        $daun = Daun::find($id);
        return view('Product_custom.daun.edit', compact('daun'));
    }

    public function updateDaun(Request $request, $id)
    {
        $daun = Daun::find($id);

        $validated = $request->validate([
            'nama_daun' => 'required|string|unique:daun,nama_daun,' . $id,
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($daun->gambar && file_exists(storage_path('app/public/' . $daun->gambar))) {
                unlink(storage_path('app/public/' . $daun->gambar));
            }

            $validated['gambar'] = $request->file('gambar')->store('daun', 'public');
        }

        $daun->update($validated);

        return redirect()->route('daun.index')->with('success', 'Daun berhasil diupdate!');
    }

    public function destroyDaun($id)
    {
        $daun = Daun::find($id);

        if ($daun->gambar && file_exists(storage_path('app/public/' . $daun->gambar))) {
            unlink(storage_path('app/public/' . $daun->gambar));
        }

        $daun->delete();

        return redirect()->route('daun.index')->with('success', 'Daun berhasil dihapus!');
    }


    public function indexKertas()
    {
        $kertas = Kertas::all();
        return view('Product_custom.kertas.index', compact('kertas'));
    }

    public function createKertas()
    {
        return view('Product_custom.kertas.create');
    }

    public function storeKertas(Request $request)
    {
        $validated = $request->validate([
            'nama_kertas' => 'required|string|unique:kertas,nama_kertas',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('kertas', 'public');
        }

        Kertas::create($validated);

        return redirect()->route('kertas.index')->with('success', 'Kertas berhasil ditambahkan!');
    }

    public function editKertas($id)
    {
        $kertas = Kertas::find($id);
        return view('Product_custom.kertas.edit', compact('kertas'));
    }

    public function updateKertas(Request $request, $id)
    {
        $kertas = Kertas::find($id);

        $validated = $request->validate([
            'nama_kertas' => 'required|string|unique:kertas,nama_kertas,' . $id,
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($kertas->gambar && file_exists(storage_path('app/public/' . $kertas->gambar))) {
                unlink(storage_path('app/public/' . $kertas->gambar));
            }

            $validated['gambar'] = $request->file('gambar')->store('kertas', 'public');
        }

        $kertas->update($validated);

        return redirect()->route('kertas.index')->with('success', 'Kertas berhasil diupdate!');
    }

    public function destroyKertas($id)
    {
        $kertas = Kertas::find($id);

        if ($kertas->gambar && file_exists(storage_path('app/public/' . $kertas->gambar))) {
            unlink(storage_path('app/public/' . $kertas->gambar));
        }

        $kertas->delete();

        return redirect()->route('kertas.index')->with('success', 'Kertas berhasil dihapus!');
    }
}