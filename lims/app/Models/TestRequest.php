<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestRequest extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fpps_number',
        'lhu_number',
        'customer_id',
        'request_date',
        'delivery_type',
        'sampling_date',
        'total_samples',
        'total_tariff',
        'status',
        'source_system',
        'external_fpps_ref',
        'notes',
        'created_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'sampling_date' => 'date',
            'total_samples' => 'integer',
            'total_tariff' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Get the customer associated with this test request.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the user who created this test request.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the sampling schedules associated with this test request.
     */
    public function samplingSchedules()
    {
        return $this->hasMany(SamplingSchedule::class, 'test_request_id');
    }

    /**
     * Get the samples associated with this test request.
     */
    public function samples()
    {
        return $this->hasMany(Sample::class, 'test_request_id');
    }

    /**
     * Get the verification logs associated with this test request.
     */
    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class, 'test_request_id');
    }
}