<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consultation extends Model
{
    use HasFactory;
    public function procedures():BelongsToMany
    {
        return $this->belongsToMany(Procedure::class,'consultations_procedures', 'consultation_id', 'procedure_id');
    }
    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);

    }

    public function vet(): BelongsTo
    {
        return $this->belongsTo(Vet::class);

    }

}
