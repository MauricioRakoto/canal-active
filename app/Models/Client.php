<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $primaryKey = 'client_id';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'nom_client',
        'prenom_client',
        'tel',
        'type',
        'heure_active',
        'before',
        'after',
        'date_fin',
        'date_expirer',
    ];

    protected $casts = [
        // 👇 before et after supprimés — ce sont des strings pas des dates !
        'date_fin'     => 'date',
        'date_expirer' => 'date',
        'heure_active' => 'string',
    ];
}
