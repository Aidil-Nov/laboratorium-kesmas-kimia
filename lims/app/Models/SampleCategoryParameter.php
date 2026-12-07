<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SampleCategoryParameter extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sample_category_id',
        'parameter_id',
        'unit',
        'comparison_type',
        'min_value',
        'max_value',
        'exact_value',
        'standard_label',
        'tariff',
        'regulation_ref',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_value' => 'decimal:4',
            'max_value' => 'decimal:4',
            'tariff' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the sample category associated with this mapping.
     */
    public function sampleCategory()
    {
        return $this->belongsTo(SampleCategory::class, 'sample_category_id');
    }

    /**
     * Get the parameter associated with this mapping.
     */
    public function parameter()
    {
        return $this->belongsTo(Parameter::class, 'parameter_id');
    }

    /**
     * Get the sample test parameters that use this mapping.
     */
    public function sampleTestParameters()
    {
        return $this->hasMany(SampleTestParameter::class, 'sample_category_parameter_id');
    }
}