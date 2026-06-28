<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        // Menampilkan semua reservasi beserta data tamu (Eager Loading) untuk kebutuhan laporan [cite: 2, 7]
        $bookings = Booking::with(['guest', 'user'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        // Memanfaatkan Database Transaction agar data aman saat insert ke banyak tabel sekaligus
        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'booking_code' => 'BK-' . strtoupper(Str::random(8)),
                'guest_id' => $request->guest_id,
                'user_id' => auth()->id() ?? 1, // Petugas yang sedang login
                'booking_date' => now(),
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'total_guest' => $request->total_guest,
                'total_price' => 0, // Akan dihitung dari kamar yang dipilih
                'status' => 'Pending'
            ]);

            $totalPrice = 0;

            // Memasukkan data ke tabel pivot booking_rooms
            foreach ($request->rooms as $roomId) {
                $room = Room::findOrFail($roomId);
                $booking->rooms()->attach($room->id, [
                    'room_price' => $room->type->price
                ]);
                
                // Ubah status kamar menjadi Terisi
                $room->update(['status' => 'Occupied']);
                $totalPrice += $room->type->price;
            }

            // Update total harga riil reservasi
            $booking->update(['total_price' => $totalPrice]);

            DB::commit();
            return redirect()->route('bookings.index')->with('success', 'Reservasi berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}