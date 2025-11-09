<?php

namespace App\Http\Controllers;

use App\Models\transaksi;
use Illuminate\Container\Attributes\Auth;
use Midtrans\Snap;
use Illuminate\Http\Request;
use Midtrans\Config;
use Illuminate\Http\JsonResponse;

class MidtransController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function createTransaction(Request $request)
    {
        $transaksi = transaksi::create([
            'user_id' => $request->user_id,
            'barang_id' => $request->produk_id,
            'harga' => $request->harga,
            'pembayaran' => $request->pembayaran,
            'status' => 'peding'
        ]);
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.serverKey');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;
        $params = [
            'transaction_details' => [
                'order_id' => rand(),
                'gross_amount' => $request->pembayaran,
            ],
            'customer_details' => [
                'first_name' => $request->nama,
                'email' => $request->user_email,
                'phone' => '081234567897'
            ],
            'item_details' => [
                [
                    'id' => $request->produk_id,
                    'price' => $request->pembayaran,
                    'quantity' => 1,
                    'name' => $request->nama,
                ]
            ],
        ];
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $transaksi->token_pembayaran = $snapToken;
        $transaksi->save();
        return view('pay', ['token' => $transaksi->token_pembayaran]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
