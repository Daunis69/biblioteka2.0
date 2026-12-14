<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filiale extends Model
{
    protected $table = 'filiales';

    public $timestamps = false;

    protected $fillable = ['nosaukums', 'atrasanas_vieta'];

    public function eksemplari(): HasMany
    {
        return $this->hasMany(Eksemplars::class, 'filiales_id');
    }
}
