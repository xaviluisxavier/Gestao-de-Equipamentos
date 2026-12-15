<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipment extends Model {
    use HasFactory;
    protected $fillable = ['nome', 'descricao', 'estado'];

    public function reservations() {
        return $this->hasMany(Reservation::class);
    }

    public function loans() {
        return $this->hasMany(Loan::class);
    }
}
