<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'equipment_id', 'data_levantamento', 'data_devolucao_prevista', 'data_devolucao_real', 'estado'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function equipment() {
        return $this->belongsTo(Equipment::class);
    }
}
