<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Eksemplars extends Model
{
    protected $table = 'eksemplari';

    public $timestamps = false;

    protected $fillable = ['gramatas_id', 'filiales_id'];

    public function gramata(): BelongsTo
    {
        return $this->belongsTo(Gramata::class, 'gramatas_id');
    }

    public function filiale(): BelongsTo
    {
        return $this->belongsTo(Filiale::class, 'filiales_id');
    }

    public function izsniegumi(): HasMany
    {
        return $this->hasMany(Izsniegums::class, 'eksemplara_id');
    }

    /** Pašreizējais (neatgrieztais) izsniegums, ja tāds ir. */
    public function aktivaisIzsniegums(): HasOne
    {
        return $this->hasOne(Izsniegums::class, 'eksemplara_id')->whereNull('atgriezts');
    }

    public function parvietojumi(): HasMany
    {
        return $this->hasMany(Parvietojums::class, 'eksemplara_id');
    }
}
