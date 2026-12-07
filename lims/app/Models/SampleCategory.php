<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SampleCategory extends Model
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
        'has_quality_standard',
        'description',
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
            'has_quality_standard' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the samples belonging to this category.
     */
    public function samples()
    {
        return $this->hasMany(Sample::class, 'sample_category_id');
    }

    /**
     * Get the parameter mappings for this category.
     */
    public function categoryParameters()
    {
        return $this->hasMany(SampleCategoryParameter::class, 'sample_category_id');
    }
}