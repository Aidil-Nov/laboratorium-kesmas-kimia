<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'test_request_id',
        'sample_id',
        'sample_test_parameter_id',
        'actor_id',
        'role_snapshot',
        'stage',
        'action',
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
            'created_at' => 'datetime',
        ];
    }

    /**
     * Get the test request associated with this verification log.
     */
    public function testRequest()
    {
        return $this->belongsTo(TestRequest::class, 'test_request_id');
    }

    /**
     * Get the sample associated with this verification log.
     */
    public function sample()
    {
        return $this->belongsTo(Sample::class, 'sample_id');
    }

    /**
     * Get the sample test parameter associated with this verification log.
     */
    public function sampleTestParameter()
    {
        return $this->belongsTo(SampleTestParameter::class, 'sample_test_parameter_id');
    }

    /**
     * Get the actor (user) who performed this verification action.
     */
    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}