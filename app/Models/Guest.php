<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $table = 'hospedes';

    public $timestamps = false;

    protected $fillable = [
        'clientCode',
        'nome',
        'tipoDocumento',
        'numeroDocumento',
        'telefone',
        'nacionalidade',
        'email',
        'criadoEm',
    ];

    protected function casts(): array
    {
        return [
            'criadoEm' => 'datetime',
        ];
    }
}
