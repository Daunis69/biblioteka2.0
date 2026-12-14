<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Parvietojums extends Model
{
    protected $table = 'parvietojumi';

    public $timestamps = false;

    /** Datumi tiek glabāti bez laika, tāpat kā SQL DATE kolonnās. */
    protected $dateFormat = 'Y-m-d';

    protected $fillable = ['eksemplara_id', 'no_filiales_id', 'uz_filiali_id', 'datums'];

    protected $casts = ['datums' => 'date'];

    public function eksemplars(): BelongsTo
    {
        return $this->belongsTo(Eksemplars::class, 'eksemplara_id');
    }

    public function noFiliales(): BelongsTo
    {
        return $this->belongsTo(Filiale::class, 'no_filiales_id');
    }

    public function uzFiliali(): BelongsTo
    {
        return $this->belongsTo(Filiale::class, 'uz_filiali_id');
    }
}
