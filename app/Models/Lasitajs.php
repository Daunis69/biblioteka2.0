<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lasitajs extends Model
{
    protected $table = 'lasitaji';

    public $timestamps = false;

    protected $fillable = ['vards', 'uzvards', 'epasts'];

    public function izsniegumi(): HasMany
    {
        return $this->hasMany(Izsniegums::class, 'lasitaja_id');
    }

    public function getPilnsVardsAttribute(): string
    {
        return $this->vards.' '.$this->uzvards;
    }
}
