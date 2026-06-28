<?php

namespace App\Services;

use App\Models\RoomType;
use App\Models\Facility;
use App\Models\HotelService;

class LogicLandingPage
{
    /**
     * Mengambil semua data yang dibutuhkan untuk Landing Page secara komplit.
     */
    public function getSchemaData()
    {
        return [
            'roomTypes'     => RoomType::with(['rooms' => function($q) {
                                    $q->where('status', 'Available');
                               }])->get(),
            'facilities'    => Facility::take(6)->get(), // Ambil 6 fasilitas utama
            'hotelServices' => HotelService::take(4)->get(), // Ambil 4 layanan tambahan
            'testimonials'  => $this->getStaticTestimonials() // Data testimoni dinamis/statis
        ];
    }

    /**
     * Data testimoni tamu hotel (Statis sebagai pelengkap tampilan bagus)
     */
    private function getStaticTestimonials()
    {
        return [
            [
                'name' => 'Sheila Nya',
                'role' => 'Business Traveler',
                'comment' => 'Pelayanan dari petugas sangat cepat saat check-in. Kamar tipe Suite sangat bersih dan pemandangannya luar biasa!',
                'avatar' => 'assets/images/avatar1.jpg'
            ],
            [
                'name' => 'Budi Santoso',
                'role' => 'Family Traveler',
                'comment' => 'Fasilitas kolam renang dan spa sangat ramah anak. Proses pembayaran menggunakan QRIS juga sangat praktis.',
                'avatar' => 'assets/images/avatar2.jpg'
            ]
        ];
    }
}