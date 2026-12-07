<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SamplingSchedule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'test_request_id',
        'planned_date',
        'actual_date',
        'location_address',
        'officer_id',
        'officer_name',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'planned_date' => 'date',
            'actual_date' => 'datetime',
        ];
    }

    /**
     * Get the test request associated with this sampling schedule.
     */
    public function testRequest()
    {
        return $this->belongsTo(TestRequest::class, 'test_request_id');
    }

    /**
     * Get the officer (user) assigned to this sampling schedule.
     */
    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}