<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sample extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'test_request_id',
        'sample_category_id',
        'sample_code',
        'sample_label',
        'condition_notes',
        'status',
    ];

    /**
     * Get the test request associated with this sample.
     */
    public function testRequest()
    {
        return $this->belongsTo(TestRequest::class, 'test_request_id');
    }

    /**
     * Get the sample category associated with this sample.
     */
    public function sampleCategory()
    {
        return $this->belongsTo(SampleCategory::class, 'sample_category_id');
    }

    /**
     * Get the sample test parameters associated with this sample.
     */
    public function sampleTestParameters()
    {
        return $this->hasMany(SampleTestParameter::class, 'sample_id');
    }

    /**
     * Get the verification logs associated with this sample.
     */
    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class, 'sample_id');
    }
}