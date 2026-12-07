<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SampleTestParameter extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sample_id',
        'sample_category_parameter_id',
        'assigned_analyst_id',
        'analysis_date',
        'input_mode',
        'formula_type_used',
        'raw_data',
        'calculated_value',
        'final_value_numeric',
        'final_value_text',
        'compliance_status',
        'item_status',
        'revision_notes',
        'unit_snapshot',
        'comparison_type_snapshot',
        'min_value_snapshot',
        'max_value_snapshot',
        'exact_value_snapshot',
        'standard_label_snapshot',
        'tariff_snapshot',
        'submitted_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'analysis_date' => 'date',
            'raw_data' => 'array',
            'calculated_value' => 'decimal:4',
            'final_value_numeric' => 'decimal:4',
            'min_value_snapshot' => 'decimal:4',
            'max_value_snapshot' => 'decimal:4',
            'tariff_snapshot' => 'decimal:2',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the sample associated with this test parameter.
     */
    public function sample()
    {
        return $this->belongsTo(Sample::class, 'sample_id');
    }

    /**
     * Get the sample category parameter mapping associated with this test parameter.
     */
    public function sampleCategoryParameter()
    {
        return $this->belongsTo(SampleCategoryParameter::class, 'sample_category_parameter_id');
    }

    /**
     * Get the assigned analyst (user) for this test parameter.
     */
    public function assignedAnalyst()
    {
        return $this->belongsTo(User::class, 'assigned_analyst_id');
    }

    /**
     * Get the verification logs associated with this test parameter.
     */
    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class, 'sample_test_parameter_id');
    }
}