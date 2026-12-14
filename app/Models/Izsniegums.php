<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Izsniegums extends Model
{
    protected $table = 'izsniegumi';

    public $timestamps = false;

    /** Datumi tiek glabāti bez laika, tāpat kā SQL DATE kolonnās. */
    protected $dateFormat = 'Y-m-d';

    protected $fillable = ['eksemplara_id', 'lasitaja_id', 'izsniegts', 'atgriezts'];

    protected $casts = ['izsniegts' => 'date', 'atgriezts' => 'date'];

    public function eksemplars(): BelongsTo
    {
        return $this->belongsTo(Eksemplars::class, 'eksemplara_id');
    }

    public function lasitajs(): BelongsTo
    {
        return $this->belongsTo(Lasitajs::class, 'lasitaja_id');
    }
}
