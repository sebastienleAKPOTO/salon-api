<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    /**
     * Les champs qui peuvent être remplis en masse
     */
    protected $fillable = [
        'client_id',
        'coiffeur_id',
    ];

    // ========== RELATIONS ==========

    /**
     * Un favori appartient à un client (relation N-1)
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Un favori appartient à un coiffeur (relation N-1)
     */
    public function coiffeur()
    {
        return $this->belongsTo(Coiffeur::class);
    }
}
