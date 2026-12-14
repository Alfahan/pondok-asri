<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::role('admin')->first();

        $news = [
            [
                'title' => 'Jadwal Kerja Bakti Bulan Ini',
                'content' => 'Kerja bakti rutin akan dilaksanakan pada hari Minggu pukul 07.00 WIB. Titik kumpul di pos keamanan. Mohon partisipasi seluruh warga.',
                'status' => 'published',
            ],
            [
                'title' => 'Pembayaran Iuran Bulanan',
                'content' => 'Pembayaran iuran lingkungan dan DKM dapat dilakukan melalui bendahara masing-masing atau transfer ke rekening kas yang tertera. Mohon unggah bukti pembayaran melalui menu Pembayaran.',
                'status' => 'published',
            ],
            [
                'title' => 'Perbaikan Lampu Jalan Blok B',
                'content' => 'Perbaikan lampu penerangan jalan di Blok B sedang berlangsung dan ditargetkan selesai minggu ini.',
                'status' => 'published',
            ],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(
                ['slug' => News::makeUniqueSlug($item['title'])],
                [
                    'user_id' => $admin->id,
                    'title' => $item['title'],
                    'content' => $item['content'],
                    'status' => $item['status'],
                    'allow_comments' => true,
                    'published_at' => now(),
                ]
            );
        }
    }
}
