<?php

namespace App\Http\Controllers;

use App\Models\UlasanProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{

    // Melihat semua ulasan berdasarkan produk
    public function index($productId)
    {
        $ulasan = UlasanProduk::where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $ulasan
        ]);
    }

    // Menambahkan ulasan baru
    public function store(Request $request, $productId)
    {

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('ulasan_foto', 'public');
        }

        UlasanProduk::create([
            'IDpesanan'  => $request->IDpesanan,
            'customerID' => $request->customerID ?? 'guest',
            'nama'       => $request->nama ?? 'User',
            'namaproduk' => $request->namaproduk,
            'isi_ulasan' => $request->isi_ulasan,
            'rating'     => $request->rating,
            'foto'       => $fotoPath,
            'product_id' => $productId,
        ]);

        return redirect()->route('reviews.show', $productId)
            ->with('success', 'Ulasan berhasil ditambahkan!');
    }

    public function showPage($productId)
    {
        // Data dummy sementara untuk testing mandiri
        // Nanti diganti dengan data asli setelah gabung kelompok
        $produk = (object)[
            'id'          => 1,
            'namaproduk'  => 'TITAN-X MECHANICAL KEYBOARD',
            'harga'       => 2499000,
            'stok'        => 50
        ];

        $pesanan = (object)[
            'IDpesanan'   => 'CG-9921-X',
            'customerID'  => '1',
            'namaproduk'  => 'TITAN-X MECHANICAL KEYBOARD',
            'total_harga' => 2499000
        ];

        $pendingReviews = collect([]);

        $ulasan = UlasanProduk::where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ulasan.index', compact('produk', 'ulasan', 'pendingReviews', 'pesanan'));
    }
}
