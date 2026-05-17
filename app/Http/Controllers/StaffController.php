<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; 
use DB;
use App\Models\Staff;

class StaffController extends Controller
{
    // Menampilkan semua data staff
    public function index()
    {
        $ar_staff = Staff::orderBy('id', 'desc')->get();
        return view('staff.index', compact('ar_staff'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('staff.form');
    }

    // Menyimpan data baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nip'    => 'required',
            'name'   => 'required',
            'gender' => 'required',
            'alamat' => 'nullable',
            'email'  => 'nullable|email',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('fotos', 'public');
        }

        Staff::create([
            'nip'    => $request->nip,
            'name'   => $request->name,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email'  => $request->email,
            'foto'   => $fotoPath,
        ]);

        return redirect()->route('staff.index')->with('success', 'Data staff berhasil ditambahkan!');
    }

    // Menampilkan detail satu data staff
    public function show($id)
    {
        $staff = Staff::findOrFail($id);
        return view('staff.show', compact('staff'));
    }

    // Menampilkan form edit data
    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('staff.formedit', compact('staff'));
    }

    // Menyimpan perubahan data ke database
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip'    => 'required',
            'name'   => 'required',
            'gender' => 'required',
            'alamat' => 'nullable',
            'email'  => 'nullable|email',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $staff = Staff::findOrFail($id);

        $fotoPath = $staff->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('fotos', 'public');
        }

        $staff->update([
            'nip'    => $request->nip,
            'name'   => $request->name,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email'  => $request->email,
            'foto'   => $fotoPath,
        ]);

        return redirect()->route('staff.index')->with('success', 'Data staff berhasil diupdate!');
    }

    // Menghapus data dari database
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Data staff berhasil dihapus!');
    }
}