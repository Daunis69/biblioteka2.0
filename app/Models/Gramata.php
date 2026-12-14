<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gramata extends Model
{
    protected $table = 'gramatas';

    public $timestamps = false;

    protected $fillable = ['nosaukums', 'autors', 'gads'];

    public function eksemplari(): HasMany
    {
        return $this->hasMany(Eksemplars::class, 'gramatas_id');
    }
}
