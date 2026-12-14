<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\ComplaintLog;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bendahara = User::role('bendahara_lingkungan')->first();

        $samples = [
            [
                'unit' => 'A-01',
                'title' => 'Lampu Jalan Depan Rumah Mati',
                'description' => 'Lampu penerangan di depan rumah sudah mati sejak tiga hari lalu, mohon segera diperbaiki.',
                'status' => 'pending',
            ],
            [
                'unit' => 'B-02',
                'title' => 'Sampah Menumpuk di TPS',
                'description' => 'Sampah di tempat pembuangan sementara sudah menumpuk dan menimbulkan bau.',
                'status' => 'solved',
            ],
        ];

        foreach ($samples as $index => $sample) {
            $unit = Unit::where('blok', explode('-', $sample['unit'])[0])
                ->where('nomor', explode('-', $sample['unit'])[1])
                ->first();

            if (! $unit) {
                continue;
            }

            $warga = User::where('unit_id', $unit->id)->first();

            if (! $warga) {
                continue;
            }

            $complaint = Complaint::updateOrCreate(
                ['ticket_number' => 'TKT-' . now()->format('Ym') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT)],
                [
                    'unit_id' => $unit->id,
                    'user_id' => $warga->id,
                    'title' => $sample['title'],
                    'description' => $sample['description'],
                    'status' => $sample['status'],
                    'closed_at' => $sample['status'] === 'solved' ? now() : null,
                ]
            );

            ComplaintLog::updateOrCreate(
                [
                    'complaint_id' => $complaint->id,
                    'new_status' => $complaint->status,
                ],
                [
                    'user_id' => $complaint->status === 'pending' ? $warga->id : $bendahara->id,
                    'old_status' => $complaint->status === 'pending' ? null : 'pending',
                    'note' => $complaint->status === 'pending'
                        ? 'Keluhan dibuat oleh warga.'
                        : 'Keluhan telah ditangani.',
                ]
            );
        }
    }
}
