<?php

use Illuminate\Support\Facades\Schedule;
use App\Models\Loan;
use Carbon\Carbon;

Schedule::call(function () {
    Loan::where('estado', 'ativo')
        ->whereDate('data_devolucao_prevista', '<', Carbon::today())
        ->update(['estado' => 'atrasado']);
})->daily()->name('marcar_atrasos');
