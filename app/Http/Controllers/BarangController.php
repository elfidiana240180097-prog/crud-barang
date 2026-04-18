<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = \App\Models\Barang::all();
    return view('barangs.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barangs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Barang::create($request->all());
        return redirect('/barangs');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
{
    //
}

public function edit($id)
{
    $barang = \App\Models\Barang::find($id);

    if (!$barang) {
        return "Data tidak ditemukan";
    }

    return view('barangs.edit', compact('barang'));
}

public function update(Request $request, $id)
{
    $barang = \App\Models\Barang::find($id);
    $barang->update($request->all());

    return redirect('/barangs');
}

public function destroy($id)
{
    $barang = \App\Models\Barang::find($id);
    $barang->delete();

    return redirect('/barangs');
}
}
