<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('home', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fileName = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('uploads'), $fileName);

        Product::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'gambar' => 'uploads/' . $fileName,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }
}
