<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\CssSelector\Node\FunctionNode;
use App\Models\mahasiswa;


class MhsContorller extends Controller
{
    public function index() {
        $mahasiswa = mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create() {
        return view('mahasiswa.create');
    }

    public function store(Request $request) {
        $mahasiswa = mahasiswa::create($request->all());
        return redirect ('/mahasiswa');
    }

    public function edit($id) {
        $mahasiswa = mahasiswa::find($id); 
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id) {
        $mahasiswa = mahasiswa::find($id);
        $mahasiswa->update($request->all());
        return redirect('/mahasiswa');
    }

    public function destroy($id) {
        $mahasiswa = mahasiswa::find($id);
        $mahasiswa->delete();
        return redirect('/mahasiswa');
    }
}
