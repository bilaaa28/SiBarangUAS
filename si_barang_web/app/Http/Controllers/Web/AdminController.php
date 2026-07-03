<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $stokRendah = Barang::where('stok', '<=', 5)->count();

        return view('admin.dashboard', compact('totalBarang', 'totalKategori', 'stokRendah'));
    }

    // --- BARANG ---
    public function barangIndex(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga_jual', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga_jual', '<=', $request->harga_max);
        }

        if ($request->boolean('stok_rendah')) {
            $query->where('stok', '<=', 5);
        }

        $barangs = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('admin.barang.index', compact('barangs', 'kategoris'));
    }

    public function barangCreate()
    {
        $kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();
        return view('admin.barang.create', compact('kategoris'));
    }

    public function barangStore(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|min:3|max:255',
            'harga_beli' => 'required|numeric|min:1',
            'harga_jual' => 'required|numeric|min:1|gte:harga_beli',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:1000',
            'stok' => 'required|integer|min:0',
        ], [
            'nama_barang.required' => 'Nama Barang wajib diisi.',
            'nama_barang.min' => 'Nama Barang minimal 3 karakter.',
            'harga_beli.required' => 'Modal/Harga Beli wajib diisi.',
            'harga_beli.numeric' => 'Modal harus berupa angka.',
            'harga_beli.min' => 'Modal harus lebih dari 0.',
            'harga_jual.required' => 'Harga Jual wajib diisi.',
            'harga_jual.numeric' => 'Harga Jual harus berupa angka.',
            'harga_jual.gte' => 'Harga Jual tidak boleh lebih kecil dari Modal/Harga Beli.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
        ]);

        Barang::create($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil disimpan.');
    }

    public function barangEdit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();
        return view('admin.barang.edit', compact('barang', 'kategoris'));
    }

    public function barangUpdate(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|min:3|max:255',
            'harga_beli' => 'required|numeric|min:1',
            'harga_jual' => 'required|numeric|min:1|gte:harga_beli',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:1000',
            'stok' => 'required|integer|min:0',
        ], [
            'nama_barang.required' => 'Nama Barang wajib diisi.',
            'nama_barang.min' => 'Nama Barang minimal 3 karakter.',
            'harga_beli.required' => 'Modal/Harga Beli wajib diisi.',
            'harga_beli.numeric' => 'Modal harus berupa angka.',
            'harga_beli.min' => 'Modal harus lebih dari 0.',
            'harga_jual.required' => 'Harga Jual wajib diisi.',
            'harga_jual.numeric' => 'Harga Jual harus berupa angka.',
            'harga_jual.gte' => 'Harga Jual tidak boleh lebih kecil dari Modal/Harga Beli.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
        ]);

        $barang->update($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function barangDestroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil dihapus.');
    }

    // --- KATEGORI ---
    public function kategoriIndex()
    {
        $kategoris = Kategori::withCount('barangs')->orderBy('nama_kategori', 'asc')->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function kategoriStore(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        Kategori::create($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id,
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function kategoriDestroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($kategori->barangs()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang terkait.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
