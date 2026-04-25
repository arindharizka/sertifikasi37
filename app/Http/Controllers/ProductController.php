<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Exports\ProductExport; // ✅ disesuaikan
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->search;
    $sort = $request->get('sort', 'id');
    $direction = $request->get('direction', 'asc');

    // ✅ whitelist kolom yang boleh di-sort
    $allowedSorts = [
        'id',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'created_at',
        'updated_at'
    ];

    // kalau kolom tidak valid → default ke id
    if (!in_array($sort, $allowedSorts)) {
        $sort = 'id';
    }

    $products = Product::when($search, function ($query) use ($search) {
            $query->where('nama_produk', 'like', "%$search%")
                  ->orWhere('deskripsi', 'like', "%$search%");
        })
        ->orderBy($sort, $direction)
        ->paginate(5);

    return view('products.index', compact('products'));
}

    /**
     * Show form create
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store data
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer|min:0'
        ]);

        Product::create($request->all());

        return redirect('/products')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Show detail
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Edit form
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer|min:0'
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect('/products')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Delete data
     */
    public function destroy($id)
    {
        Product::destroy($id);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * ✅ EXPORT PDF (FINAL SESUAI INSTRUKSI)
     */
    public function exportPdf()
    {
        $products = Product::orderBy('id')->get();

        return Pdf::loadView('products.export_pdf', compact('products'))
            ->download('produk.pdf');
    }

    /**
     * ✅ EXPORT EXCEL (FINAL SESUAI INSTRUKSI)
     */
    public function exportExcel()
    {
        return Excel::download(new ProductExport, 'produk.xlsx');
    }
}