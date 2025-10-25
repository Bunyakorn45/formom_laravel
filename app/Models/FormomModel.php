<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormomModel extends Model
{
    protected $table = 'Tebel_Formom';
    protected $primaryKey = 'Id_Formom';
    public $timestamps = false;

    protected $fillable = [
        'First_Name',
        'Last_Name',
        'Created_At',
    ];
}