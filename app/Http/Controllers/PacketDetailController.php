<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PacketDetail;

class PacketDetailController extends Controller
{
    public function index()
    {
        if (!session('pickup_id')) {
            return redirect('/pickup')->with('error', 'Harap lengkapi data pickup terlebih dahulu.');
        }

        return view('layouts.packetdetail');
    }


    public function store(Request $request)
    {
        $request->validate([
            'pickup_id' => 'required|exists:pickups,id',
            'item_type' => 'required|string',
            'item_name' => 'required|string',
            'weight' => 'required|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'amount' => 'required|numeric|min:1',
            'service_type' => 'required|string',
            'message' => 'nullable|string',
        ]);

        // Harga per jenis item
        // Harga per jenis item
        $itemTypePrices = [
            'Document' => 5000,
            'Electronic' => 15000,
            'Clothing' => 8000,
            'Food' => 10000,
            'Fragile' => 20000,
            'Gift' => 12000,
            'Other' => 7000
        ];

        // Biaya berdasarkan jenis layanan
        // Biaya berdasarkan jenis layanan
        $serviceFees = [
            'REGULER' => 0,
            'DOCUMENT' => 2000,
            'NEXTDAY' => 5000,
            'SAMEDAY' => 10000
        ];

        // Ambil data dari request
        $weight = (float) $request->weight;
        $height = (float) ($request->height ?? 10);
        $width = (float) ($request->width ?? 10);
        $length = (float) ($request->length ?? 10);
        $amount = (int) $request->amount;

        $baseItemPrice = $itemTypePrices[$request->item_type] ?? 0;

        // Hitung biaya berat
        $weightFee = 10000;
        if ($weight > 5) {
            $weightFee += ceil(($weight - 5) / 2) * 2000;
        }

        // Hitung biaya dimensi
        $dimensionFee = 10000;
        foreach ([$height, $width, $length] as $val) {
            if ($val > 10) {
                $dimensionFee += ceil(($val - 10) / 5) * 2000;
            }
        }

        $serviceFee = $serviceFees[$request->service_type] ?? 0;

        $perItemTotal = $baseItemPrice + $weightFee + $dimensionFee + $serviceFee;
        $totalPrice = $perItemTotal * $amount;

        // Simpan ke database
        $packetDetail = PacketDetail::create([
            'pickup_id' => $request->pickup_id,
            'item_type' => $request->item_type,
            'item_name' => $request->item_name,
            'weight' => $weight,
            'height' => $height,
            'width' => $width,
            'length' => $length,
            'amount' => $amount,
            'service_type' => $request->service_type,
            'message' => $request->message,
            'total_price' => $totalPrice,
        ]);

        // Simpan ID ke session
        // Simpan ID ke session
        session(['packet_detail_id' => $packetDetail->id]);

        // Redirect ke halaman payment
        return redirect()->route('payment.index');
    }

    public function reset(Request $request)
    {
        $packetDetailId = session('packet_detail_id');

        if ($packetDetailId) {
            \App\Models\PacketDetail::where('id', $packetDetailId)->delete();
            session()->forget('packet_detail_id'); // Ini WAJIB
        }

        return redirect()->route('packetdetail.index'); // Redirect kembali ke packetdetail
    }
}
