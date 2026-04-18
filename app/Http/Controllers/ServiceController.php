<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_layanan', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5);

        return view('service.index', compact('services'));
    }

    public function create()
    {
        return view('service.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga'        => 'required|numeric|min:0',
            'satuan'       => 'required|string|max:50',
        ]);

        Service::create($data);

        return redirect()->route('service.index')
            ->with('success', 'Data service berhasil ditambahkan!');
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return view('service.show', compact('service'));
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('service.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $data = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga'        => 'required|numeric|min:0',
            'satuan'       => 'required|string|max:50',
        ]);

        $service->update($data);

        return redirect()->route('service.index')
            ->with('success', 'Data service berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('service.index')
            ->with('success', 'Data service berhasil dihapus!');
    }
}