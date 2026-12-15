<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Reservation extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'equipment_id', 'data_inicio', 'data_fim', 'estado'];



    public function user() {
        return $this->belongsTo(User::class);
    }

    public function equipment() {
        return $this->belongsTo(Equipment::class);
    }
}
