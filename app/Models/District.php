<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class District extends Model
{
     protected $primaryKey = 'district_id';

    protected $fillable = ['district_name', 'state_id'];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id', 'state_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(
            BirthCertificateApplication::class,
            'district_id',
            'district_id'
        );
    }
}
