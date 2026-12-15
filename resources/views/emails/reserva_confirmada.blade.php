<!DOCTYPE html>
<html>
<head>
    <title>Reserva Confirmada</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
<h2>Olá, {{ $reservation->user->name }}!</h2>

<p>A tua reserva foi registada com sucesso no nosso sistema.</p>

<div style="background-color: #f4f4f4; padding: 15px; border-radius: 5px;">
    <p><strong>Equipamento:</strong> {{ $reservation->equipment->nome }}</p>
    <p><strong>Data de Início:</strong> {{ $reservation->data_inicio }}</p>
    <p><strong>Data de Fim:</strong> {{ $reservation->data_fim }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($reservation->estado) }}</p>
</div>

<p>Obrigado por utilizares a nossa plataforma!</p>
</body>
</html>
