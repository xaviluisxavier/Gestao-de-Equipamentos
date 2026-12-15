<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Empréstimos</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; color: #333; }
    </style>
</head>
<body>
<h2>Relatório - Histórico de Empréstimos</h2>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Equipamento</th>
        <th>Data Início</th>
        <th>Estado</th>
    </tr>
    </thead>
    <tbody>
    @foreach($loans as $loan)
        <tr>
            <td>{{ $loan->id }}</td>
            <td>{{ $loan->user->name }}</td>
            <td>{{ $loan->equipment->nome }}</td>
            <td>{{ $loan->data_levantamento }}</td>
            <td>{{ ucfirst($loan->estado) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
