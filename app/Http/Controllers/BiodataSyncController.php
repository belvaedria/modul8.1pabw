<?php
namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BiodataSyncController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Melindungi dengan middleware login
    }

    // index, create, edit menggunakan view()
    public function index() {
        $biodatas = Biodata::all();
        return view('biodata.index_sync', compact('biodatas'));
    }

    public function create() {
        return view('biodata.create_sync');
    }

    public function edit($id) {
        $biodata = Biodata::findOrFail($id);
        return view('biodata.edit_sync', compact('biodata'));
    }

    // store, update, destroy menggunakan redirect()
    public function store(Request $request) {
        $request->validate([ /* ... validasi ... */ ]);
        Biodata::create($request->all());
        return redirect()->route('biodata.sync.index')->with('success', 'Data disimpan (SYNC).');
    }

    public function update(Request $request, $id) {
        $request->validate([ /* ... validasi ... */ ]);
        Biodata::findOrFail($id)->update($request->all());
        return redirect()->route('biodata.sync.index')->with('success', 'Data diperbarui (SYNC).');
    }

    public function destroy($id) {
        Biodata::destroy($id);
        return redirect()->route('biodata.sync.index')->with('success', 'Data dihapus (SYNC).');
    }
}