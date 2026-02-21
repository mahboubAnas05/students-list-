<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stagiaire extends Model
{
    // 
    protected $table = 'stagiaires';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'completedName',
        'gender',
        'dateNaissance',
        'note',
        'groupe'
    ];
}
