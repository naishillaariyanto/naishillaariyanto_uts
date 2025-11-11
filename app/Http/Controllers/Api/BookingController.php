<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return Booking::orderByDesc('id')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'in:pending,disetujui,ditolak',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $booking = Booking::create($data);
        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        return $booking;
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'tanggal_mulai' => 'sometimes|date',
            'tanggal_selesai' => 'sometimes|date|after:tanggal_mulai',
            'status' => 'sometimes|in:pending,disetujui,ditolak',
            'keterangan' => 'sometimes|string|max:255',
        ]);

        $booking->update($data);
        return response()->json($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->noContent(); // 204
    }
}