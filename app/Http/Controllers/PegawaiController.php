<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('keyword');
        
        $query = Pegawai::with('pekerjaan')->whereNull('deleted_at');
        
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }
        
        $data = $query->paginate(5);
        
        return view('pegawai.index', compact('data'));
    }

    public function create()
    {
        $pekerjaans = Pekerjaan::whereNull('deleted_at')->get();
        return view('pegawai.create', compact('pekerjaans'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawai,email',
            'gender' => 'required|in:male,female',
            'is_active' => 'sometimes|boolean',
            'captcha'=>'required|captcha'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pegawai = new Pegawai();
        $pegawai->pekerjaan_id = $request->pekerjaan_id;
        $pegawai->nama = $request->nama;
        $pegawai->email = $request->email;
        $pegawai->gender = $request->gender;
        $pegawai->is_active = $request->has('is_active') ? true : false;
        
        if ($pegawai->save()) {
            return redirect()->route('pegawai.index')
                ->with('success', 'Data pegawai berhasil ditambahkan!');
        }
        
        return redirect()->route('pegawai.index')
            ->with('error', 'Gagal menambahkan data pegawai!');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::whereNull('deleted_at')->findOrFail($id);
        $pekerjaans = Pekerjaan::whereNull('deleted_at')->get();
        
        return view('pegawai.edit', compact('pegawai', 'pekerjaans'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawai,email,' . $id,
            'gender' => 'required|in:male,female',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pegawai = Pegawai::whereNull('deleted_at')->findOrFail($id);
        $pegawai->pekerjaan_id = $request->pekerjaan_id;
        $pegawai->nama = $request->nama;
        $pegawai->email = $request->email;
        $pegawai->gender = $request->gender;
        $pegawai->is_active = $request->has('is_active') ? true : false;
        
        if ($pegawai->save()) {
            return redirect()->route('pegawai.index')
                ->with('success', 'Data pegawai berhasil diperbarui!');
        }
        
        return redirect()->route('pegawai.index')
            ->with('error', 'Gagal memperbarui data pegawai!');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        
        if ($pegawai->delete()) {
            return redirect()->route('pegawai.index')
                ->with('success', 'Data pegawai berhasil dihapus!');
        }
        
        return redirect()->route('pegawai.index')
            ->with('error', 'Gagal menghapus data pegawai!');
    }
}