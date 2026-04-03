<?php

namespace Database\Seeders;

use App\Models\JenisPengujian;
use Illuminate\Database\Seeder;

class JenisPengujianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisPengujian = [
            [
                'nama_pengujian' => 'Analisis Karakteristik Sinyal Elektronik',
                'harga_per_sampel' => 75000,
                'is_available' => true,
                'deskripsi' => 'Analisis kualitatif dan kuantitatif sinyal elektronik menggunakan oscilloscope dan spectrum analyzer untuk identifikasi karakteristik gelombang.',
                'durasi' => '1-2 hari kerja',
                'aplikasi' => [
                    'Analisis bentuk gelombang',
                    'Pengukuran frekuensi dan amplitudo',
                    'Identifikasi distorsi sinyal',
                    'Studi respons frekuensi',
                    'Quality control rangkaian'
                ],
                'icon' => 'fas fa-chart-line'
            ],
            [
                'nama_pengujian' => 'Pengujian Komponen Elektronika',
                'harga_per_sampel' => 50000,
                'is_available' => true,
                'deskripsi' => 'Pengujian dan karakterisasi komponen elektronika seperti resistor, kapasitor, induktor, transistor, dan IC menggunakan LCR meter dan alat ukur presisi.',
                'durasi' => '1-2 hari kerja',
                'aplikasi' => [
                    'Pengukuran nilai R, L, C',
                    'Karakterisasi transistor',
                    'Uji fungsi IC',
                    'Analisis kurva I-V',
                    'Quality control komponen'
                ],
                'icon' => 'fas fa-microchip'
            ],
            [
                'nama_pengujian' => 'Kalibrasi Alat Ukur',
                'harga_per_sampel' => 120000,
                'is_available' => true,
                'deskripsi' => 'Kalibrasi dan verifikasi alat ukur elektronik terhadap standar referensi untuk memastikan akurasi dan keandalan pengukuran.',
                'durasi' => '2-3 hari kerja',
                'aplikasi' => [
                    'Kalibrasi multimeter',
                    'Kalibrasi oscilloscope',
                    'Kalibrasi power supply',
                    'Verifikasi alat ukur',
                    'Sertifikasi pengukuran'
                ],
                'icon' => 'fas fa-ruler'
            ],
            [
                'nama_pengujian' => 'Pengujian Sistem Komunikasi',
                'harga_per_sampel' => 200000,
                'is_available' => false,
                'deskripsi' => 'Analisis dan pengujian sistem komunikasi nirkabel dan berkabel menggunakan spectrum analyzer dan network analyzer.',
                'durasi' => '3-5 hari kerja',
                'aplikasi' => [
                    'Analisis spektrum frekuensi',
                    'Pengujian modulasi sinyal',
                    'Uji BER (Bit Error Rate)',
                    'Analisis parameter S',
                    'Pengujian antena'
                ],
                'icon' => 'fas fa-broadcast-tower'
            ],
            [
                'nama_pengujian' => 'Pengujian Konduktivitas Listrik',
                'harga_per_sampel' => 50000,
                'is_available' => true,
                'deskripsi' => 'Pengukuran konduktivitas dan resistivitas listrik material pada berbagai kondisi suhu dan frekuensi.',
                'durasi' => '1-2 hari kerja',
                'aplikasi' => [
                    'Pengukuran resistivitas',
                    'Karakterisasi konduktor',
                    'Analisis semikonduktor',
                    'Uji material isolator',
                    'Studi temperatur koefisien'
                ],
                'icon' => 'fas fa-bolt'
            ],
            [
                'nama_pengujian' => 'Analisis Sistem Instrumentasi',
                'harga_per_sampel' => 85000,
                'is_available' => true,
                'deskripsi' => 'Analisis dan verifikasi kinerja sistem instrumentasi termasuk sensor, transduser, penguat sinyal, dan sistem akuisisi data.',
                'durasi' => '2-3 hari kerja',
                'aplikasi' => [
                    'Kalibrasi sensor',
                    'Uji karakteristik transduser',
                    'Analisis noise penguat',
                    'Verifikasi DAQ system',
                    'Pengujian sinyal kondisioner'
                ],
                'icon' => 'fas fa-wave-square'
            ]
        ];

        foreach ($jenisPengujian as $item) {
            JenisPengujian::create($item);
        }
    }
}
