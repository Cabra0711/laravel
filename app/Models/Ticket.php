<?php

namespace App\Models;

use App\TIcketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;
    // cast se usa para cuando necesita que nos mapee nuestro enum en un tipo de valor que contiene nuestra lista dentro de este
    // el va a ser nuestro traductor para que nos mapee de entero a un valor y asi con la db, sirve de validador,
    protected function casts(): array
    {
        return [
            "status" => TicketStatus::class,
        ];
    }
}
