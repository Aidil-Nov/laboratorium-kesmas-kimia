<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SampleTestParameter;
use App\Models\Sample;
use App\Models\SampleCategoryParameter;
use App\Models\User;

class SampleTestParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = Sample::all()->keyBy('sample_code');
        $analyst = User::where('username', 'analis01')->first();

        if (!$analyst) {
            return;
        }

        $parameters = [
            [
                'sample_code' => 'SMP-2026-0001',
                'param_code' => 'PH',
                'input_mode' => 'direct',
                'final_value_numeric' => 7.2,
                'final_value_text' => '7.2',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 75000,
                'unit_snapshot' => null,
                'comparison_type_snapshot' => 'range',
                'min_value_snapshot' => 6.5,
                'max_value_snapshot' => 8.5,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '6.5 - 8.5',
                'submitted_at' => '2026-01-06 09:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0001',
                'param_code' => 'TDS',
                'input_mode' => 'direct',
                'final_value_numeric' => 245.0,
                'final_value_text' => '245',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 85000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 500,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 500 mg/L',
                'submitted_at' => '2026-01-06 09:30:00',
            ],
            [
                'sample_code' => 'SMP-2026-0001',
                'param_code' => 'COLIFORM',
                'input_mode' => 'direct',
                'final_value_numeric' => 0,
                'final_value_text' => '0',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 120000,
                'unit_snapshot' => 'MPN/100mL',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 0,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 0 MPN/100mL',
                'submitted_at' => '2026-01-06 10:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0001',
                'param_code' => 'E_COLI',
                'input_mode' => 'direct',
                'final_value_numeric' => 0,
                'final_value_text' => '0',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 150000,
                'unit_snapshot' => 'MPN/100mL',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 0,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 0 MPN/100mL',
                'submitted_at' => '2026-01-06 10:30:00',
            ],
            [
                'sample_code' => 'SMP-2026-0001',
                'param_code' => 'FE',
                'input_mode' => 'direct',
                'final_value_numeric' => 0.15,
                'final_value_text' => '0.15',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 90000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 0.3,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 0.3 mg/L',
                'submitted_at' => '2026-01-06 11:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0001',
                'param_code' => 'NO3',
                'input_mode' => 'direct',
                'final_value_numeric' => 4.2,
                'final_value_text' => '4.2',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 95000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 10,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 10 mg/L',
                'submitted_at' => '2026-01-06 11:30:00',
            ],
            [
                'sample_code' => 'SMP-2026-0002',
                'param_code' => 'PH',
                'input_mode' => 'direct',
                'final_value_numeric' => 6.8,
                'final_value_text' => '6.8',
                'compliance_status' => 'MS',
                'item_status' => 'verified_penyelia',
                'tariff' => 75000,
                'unit_snapshot' => null,
                'comparison_type_snapshot' => 'range',
                'min_value_snapshot' => 6.0,
                'max_value_snapshot' => 9.0,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '6.0 - 9.0',
                'submitted_at' => '2026-01-13 09:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0002',
                'param_code' => 'COD',
                'input_mode' => 'formula',
                'formula_type_used' => 'titration',
                'raw_data' => [
                    'V_titran' => 25.5,
                    'V_blanko' => 0.3,
                    'Normalitas' => 0.1,
                    'BE' => 8000,
                    'V_sampel' => 50,
                ],
                'calculated_value' => 404.0,
                'final_value_numeric' => 404.0,
                'final_value_text' => '404',
                'compliance_status' => 'TMS',
                'item_status' => 'verified_penyelia',
                'tariff' => 140000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 100,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 100 mg/L',
                'submitted_at' => '2026-01-13 10:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0002',
                'param_code' => 'BOD',
                'input_mode' => 'direct',
                'final_value_numeric' => 55.0,
                'final_value_text' => '55',
                'compliance_status' => 'TMS',
                'item_status' => 'verified_penyelia',
                'tariff' => 140000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 50,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 50 mg/L',
                'submitted_at' => '2026-01-13 10:30:00',
            ],
            [
                'sample_code' => 'SMP-2026-0002',
                'param_code' => 'TSS',
                'input_mode' => 'formula',
                'formula_type_used' => 'gravimetry',
                'raw_data' => [
                    'Berat_Awal_g' => 0.1000,
                    'Berat_Akhir_g' => 0.1025,
                    'V_sampel_mL' => 100,
                ],
                'calculated_value' => 250.0,
                'final_value_numeric' => 250.0,
                'final_value_text' => '250',
                'compliance_status' => 'TMS',
                'item_status' => 'verified_penyelia',
                'tariff' => 100000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 100,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 100 mg/L',
                'submitted_at' => '2026-01-13 11:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0004',
                'param_code' => 'PH',
                'input_mode' => 'direct',
                'final_value_numeric' => 5.5,
                'final_value_text' => '5.5',
                'compliance_status' => 'TMS',
                'item_status' => 'revision_requested',
                'tariff' => 75000,
                'unit_snapshot' => null,
                'comparison_type_snapshot' => 'range',
                'min_value_snapshot' => 6.0,
                'max_value_snapshot' => 9.0,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '6.0 - 9.0',
                'submitted_at' => '2026-01-16 09:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0006',
                'param_code' => 'PH',
                'input_mode' => 'direct',
                'final_value_numeric' => 7.5,
                'final_value_text' => '7.5',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 70000,
                'unit_snapshot' => null,
                'comparison_type_snapshot' => 'range',
                'min_value_snapshot' => 6.0,
                'max_value_snapshot' => 9.0,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '6.0 - 9.0',
                'submitted_at' => '2026-02-11 09:00:00',
            ],
            [
                'sample_code' => 'SMP-2026-0006',
                'param_code' => 'COD',
                'input_mode' => 'direct',
                'final_value_numeric' => 85.0,
                'final_value_text' => '85',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 130000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 100,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 100 mg/L',
                'submitted_at' => '2026-02-11 09:30:00',
            ],
            [
                'sample_code' => 'SMP-2026-0006',
                'param_code' => 'TSS',
                'input_mode' => 'direct',
                'final_value_numeric' => 95.0,
                'final_value_text' => '95',
                'compliance_status' => 'MS',
                'item_status' => 'approved',
                'tariff' => 100000,
                'unit_snapshot' => 'mg/L',
                'comparison_type_snapshot' => 'max',
                'min_value_snapshot' => null,
                'max_value_snapshot' => 100,
                'exact_value_snapshot' => null,
                'standard_label_snapshot' => '≤ 100 mg/L',
                'submitted_at' => '2026-02-11 10:00:00',
            ],
        ];

        foreach ($parameters as $param) {
            $sample = $samples->get($param['sample_code']);

            if (!$sample) {
                continue;
            }

            $scp = SampleCategoryParameter::where('sample_category_id', $sample->sample_category_id)
                ->whereHas('parameter', function ($q) use ($param) {
                    $q->where('code', $param['param_code']);
                })
                ->first();

            if (!$scp) {
                continue;
            }

            $data = [
                'sample_id' => $sample->id,
                'sample_category_parameter_id' => $scp->id,
                'assigned_analyst_id' => $analyst->id,
                'input_mode' => $param['input_mode'],
                'final_value_numeric' => $param['final_value_numeric'],
                'final_value_text' => $param['final_value_text'],
                'compliance_status' => $param['compliance_status'],
                'item_status' => $param['item_status'],
                'unit_snapshot' => $param['unit_snapshot'],
                'comparison_type_snapshot' => $param['comparison_type_snapshot'],
                'min_value_snapshot' => $param['min_value_snapshot'],
                'max_value_snapshot' => $param['max_value_snapshot'],
                'exact_value_snapshot' => $param['exact_value_snapshot'],
                'standard_label_snapshot' => $param['standard_label_snapshot'],
                'tariff_snapshot' => $param['tariff'],
            ];

            if (isset($param['formula_type_used'])) {
                $data['formula_type_used'] = $param['formula_type_used'];
            }
            if (isset($param['raw_data'])) {
                $data['raw_data'] = $param['raw_data'];
                $data['calculated_value'] = $param['calculated_value'];
            }
            if (isset($param['submitted_at'])) {
                $data['submitted_at'] = $param['submitted_at'];
            }

            SampleTestParameter::updateOrCreate(
                [
                    'sample_id' => $sample->id,
                    'sample_category_parameter_id' => $scp->id,
                ],
                $data
            );
        }
    }
}