<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Parameter;

class ParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parameters = [
            [
                'code' => 'PH',
                'name' => 'pH',
                'default_unit' => null,
                'test_method' => 'SNI 6989.94:2019 / APHA 4500-H+ B',
                'default_formula_type' => 'direct',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'TSS',
                'name' => 'Total Suspended Solids',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 06-6989.3-2004 / APHA 2540 D',
                'default_formula_type' => 'gravimetry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'BOD',
                'name' => 'Biochemical Oxygen Demand',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 6989.72:2009 / APHA 5210 B',
                'default_formula_type' => 'direct',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'COD',
                'name' => 'Chemical Oxygen Demand',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 6989.2:2009 / APHA 5220 B',
                'default_formula_type' => 'titration',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'NH3-N',
                'name' => 'Amonia (NH3-N)',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 6989.31:2010 / APHA 4500-NH3 B',
                'default_formula_type' => 'spectrophotometry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'FE',
                'name' => 'Besi (Fe)',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 6989.92:2019 / APHA 3500-Fe B',
                'default_formula_type' => 'spectrophotometry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'DO',
                'name' => 'Dissolved Oxygen',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 06-6989.82-2004 / APHA 4500-O B',
                'default_formula_type' => 'titration',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'NO3',
                'name' => 'Nitrat (NO3)',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 6989.91:2019 / APHA 4500-NO3 B',
                'default_formula_type' => 'spectrophotometry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'PO4',
                'name' => 'Fosfat (PO4)',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 06-6989.31-2005 / APHA 4500-P E',
                'default_formula_type' => 'spectrophotometry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'CL2',
                'name' => 'Klorin Bebas (Cl2)',
                'default_unit' => 'mg/L',
                'test_method' => 'APHA 4500-Cl B',
                'default_formula_type' => 'titration',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'COLIFORM',
                'name' => 'Coliform',
                'default_unit' => 'MPN/100mL',
                'test_method' => 'SNI 06-2452:2000 / APHA 9221 B',
                'default_formula_type' => 'direct',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'E_COLI',
                'name' => 'Escherichia coli',
                'default_unit' => 'MPN/100mL',
                'test_method' => 'SNI 06-2452:2000 / APHA 9221 F',
                'default_formula_type' => 'direct',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'TDS',
                'name' => 'Total Dissolved Solids',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 06-6989.3-2004 / APHA 2540 C',
                'default_formula_type' => 'gravimetry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'OIL_GREASE',
                'name' => 'Minyak dan Lemak',
                'default_unit' => 'mg/L',
                'test_method' => 'SNI 06-6989.18-2004 / APHA 5520 B',
                'default_formula_type' => 'gravimetry',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'NOISE',
                'name' => 'Tingkat Kebisingan',
                'default_unit' => 'dB(A)',
                'test_method' => 'SNI 7156:2010',
                'default_formula_type' => 'direct',
                'formula_schema' => null,
                'is_active' => true,
            ],
            [
                'code' => 'ODOR',
                'name' => 'Bau',
                'default_unit' => null,
                'test_method' => 'SN 1000-1:2011',
                'default_formula_type' => 'direct',
                'formula_schema' => null,
                'is_active' => true,
            ],
        ];

        foreach ($parameters as $parameter) {
            Parameter::updateOrCreate(
                ['code' => $parameter['code']],
                $parameter
            );
        }
    }
}