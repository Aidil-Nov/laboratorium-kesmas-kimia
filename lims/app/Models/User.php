<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'role_id',
    'name',
    'username',
    'email',
    'nip',
    'position_title',
    'password',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the role associated with the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Get the test requests created by this user.
     */
    public function testRequests()
    {
        return $this->hasMany(TestRequest::class, 'created_by');
    }

    /**
     * Get the sampling schedules where this user is the officer.
     */
    public function samplingSchedules()
    {
        return $this->hasMany(SamplingSchedule::class, 'officer_id');
    }

    /**
     * Get the sample test parameters assigned to this user as analyst.
     */
    public function assignedSampleTestParameters()
    {
        return $this->hasMany(SampleTestParameter::class, 'assigned_analyst_id');
    }

    /**
     * Get the verification logs performed by this user.
     */
    public function verificationLogs()
    {
        return $this->hasMany(VerificationLog::class, 'actor_id');
    }

    /**
     * Get the audit logs performed by this user.
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}
