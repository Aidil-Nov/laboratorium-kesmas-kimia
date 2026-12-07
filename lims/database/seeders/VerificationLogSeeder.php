<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VerificationLog;
use App\Models\TestRequest;
use App\Models\Sample;
use App\Models\SampleTestParameter;
use App\Models\User;

class VerificationLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requests = TestRequest::all()->keyBy('fpps_number');
        $samples = Sample::all()->keyBy('sample_code');
        $analis = User::where('username', 'analis01')->first();
        $penyelia = User::where('username', 'penyelia01')->first();
        $manajerTeknis = User::where('username', 'manajer_teknis01')->first();
        $kasi = User::where('username', 'kasi01')->first();

        if (!$analis || !$penyelia || !$manajerTeknis || !$kasi) {
            return;
        }

        $logs = [
            // FPPS-2026-0001: Analis submit -> Penyelia verify -> Manajer Teknis validate -> Kasi approve
            [
                'fpps_number' => 'FPPS-2026-0001',
                'sample_code' => null,
                'stp_id' => null,
                'actor' => 'analis01',
                'role_snapshot' => 'analis',
                'stage' => 'analis_submit',
                'action' => 'submit',
                'notes' => 'Analis menginput hasil uji semua parameter untuk SMP-2026-0001.',
                'created_at' => '2026-01-06 12:00:00',
            ],
            [
                'fpps_number' => 'FPPS-2026-0001',
                'sample_code' => null,
                'stp_id' => null,
                'actor' => 'penyelia01',
                'role_snapshot' => 'penyelia',
                'stage' => 'penyelia_verify',
                'action' => 'approve',
                'notes' => 'Penyelia menyetujui hasil uji SMP-2026-0001.',
                'created_at' => '2026-01-08 09:00:00',
            ],
            [
                'fpps_number' => 'FPPS-2026-0001',
                'sample_code' => null,
                'stp_id' => null,
                'actor' => 'manajer_teknis01',
                'role_snapshot' => 'manajer_teknis',
                'stage' => 'manajer_teknis_validate',
                'action' => 'approve',
                'notes' => 'Manajer Teknis memvalidasi teknis hasil uji FPPS-2026-0001.',
                'created_at' => '2026-01-10 10:00:00',
            ],
            [
                'fpps_number' => 'FPPS-2026-0001',
                'sample_code' => null,
                'stp_id' => null,
                'actor' => 'kasi01',
                'role_snapshot' => 'kasi_kesmas',
                'stage' => 'kasi_approve',
                'action' => 'approve',
                'notes' => 'Kasi Kesmas mengesahkan LHU FPPS-2026-0001. No. LHU: 001/LHU-KIM/LABKESMAS/I/2026.',
                'created_at' => '2026-01-12 10:30:00',
            ],

            // FPPS-2026-0004: Analis submit -> Penyelia reject (revision)
            [
                'fpps_number' => 'FPPS-2026-0004',
                'sample_code' => 'SMP-2026-0005',
                'stp_id' => null,
                'actor' => 'analis01',
                'role_snapshot' => 'analis',
                'stage' => 'analis_submit',
                'action' => 'submit',
                'notes' => 'Analis menginput hasil uji SMP-2026-0005 (pH di luarRange).',
                'created_at' => '2026-01-16 10:00:00',
            ],
            [
                'fpps_number' => 'FPPS-2026-0004',
                'sample_code' => 'SMP-2026-0005',
                'stp_id' => null,
                'actor' => 'penyelia01',
                'role_snapshot' => 'penyelia',
                'stage' => 'penyelia_verify',
                'action' => 'reject_revision',
                'notes' => 'Hasil pH 5.5 tidak memenuhi rentang 6.0-9.0. Harap dilakukan uji ulang.',
                'created_at' => '2026-01-18 09:00:00',
            ],
        ];

        foreach ($logs as $log) {
            $request = $requests->get($log['fpps_number']);
            $sample = $log['sample_code'] ? ($samples->get($log['sample_code']) ?? null) : null;
            $stp = $log['stp_id'] ? SampleTestParameter::find($log['stp_id']) : null;
            $actor = User::where('username', $log['actor'])->first();

            if (!$request || !$actor) {
                continue;
            }

            VerificationLog::updateOrCreate(
                [
                    'test_request_id' => $request->id,
                    'stage' => $log['stage'],
                    'action' => $log['action'],
                    'actor_id' => $actor->id,
                ],
                [
                    'sample_id' => $sample ? $sample->id : null,
                    'sample_test_parameter_id' => $stp ? $stp->id : null,
                    'role_snapshot' => $log['role_snapshot'],
                    'notes' => $log['notes'],
                    'created_at' => $log['created_at'],
                ]
            );
        }
    }
}