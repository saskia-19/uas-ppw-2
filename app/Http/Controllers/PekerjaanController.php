<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PekerjaanController extends Controller
{
    public function index(Request $request) {
        $keyword = $request->get('keyword');
    
        $query = Pekerjaan::withCount('pegawai');  // TAMBAH withCount()
        
        if ($keyword) {
            $query->where('nama', 'like', "%{$keyword}%")
                ->orWhere('deskripsi', 'like', "%{$keyword}%");
        }
        
        $data = $query->paginate(5);
        
        return view('pekerjaan.index', compact('data'));
    }

    public function add() {
        return view('pekerjaan.add');
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        if ($validator->fails()) return redirect()->back()->with($validator->errors()->all());

        $data = new Pekerjaan();
        $data->nama = $request->nama;
        $data->deskripsi = $request->deskripsi;

        if ($data->save()) {
            return redirect()->route('pekerjaan.index')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect()->route('pekerjaan.index')->with('success', 'Data tidak tersimpan');
        }
    }

    public function edit(Request $request) {
        $data = Pekerjaan::findOrFail($request->id);
        return view('pekerjaan.edit', compact('data'));
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        if ($validator->fails()) return redirect()->back()->with($validator->errors()->all());

        $data = Pekerjaan::findOrFail($request->id);

        $data->nama = $request->nama;
        $data->deskripsi = $request->deskripsi;

        if ($data->save()) {
            return redirect()->route('pekerjaan.index')->with('success', 'Data tersimpan');
        } else {
            return redirect()->route('pekerjaan.index')->with('success', 'Data tidak tersimpan');
        }
    }

    public function destroy(Request $request) {
        $pekerjaan = Pekerjaan::findOrFail($request->id);
        if ($pekerjaan->delete()) {
            return redirect()->route('pekerjaan.index')
                ->with('success', 'Data pekerjaan berhasil dihapus!');  // TAMBAH INI
        } else {
            return redirect()->route('pekerjaan.index')
                ->with('error', 'Gagal menghapus data!');
        }
    }
}
