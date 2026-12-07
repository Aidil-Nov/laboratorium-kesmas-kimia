<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parameter extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'default_unit',
        'test_method',
        'default_formula_type',
        'formula_schema',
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
            'formula_schema' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the category parameter mappings for this parameter.
     */
    public function categoryParameters()
    {
        return $this->hasMany(SampleCategoryParameter::class, 'parameter_id');
    }
}