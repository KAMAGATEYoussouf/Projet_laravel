<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    use HasFactory;
    protected $fillable = [
        'departement_id',
        'nom',
        'prenom',
        'email',
        'contact',
        'montant_jounalier',
    ];



    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }
    /**
     * Get all of the payment for the Employer
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
