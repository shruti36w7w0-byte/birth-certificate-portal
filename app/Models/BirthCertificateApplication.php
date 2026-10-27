<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class BirthCertificateApplication extends Model
{
     protected $primaryKey = 'application_id';

    protected $fillable = [
        'baby_name',
        'gender',
        'dob',
        'mother_name',
        'father_name',
        'hospital_name',
        'lane',
        'state_id',
        'district_id',
        'pin',
    ];

    protected $casts = [
        'dob' => 'date',
        'applied_on' => 'datetime',
        'approved_on' => 'datetime',
    ];

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id', 'state_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
