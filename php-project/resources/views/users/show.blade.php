<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Перегляд користувача</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        .card { border: 1px solid #ccc; padding: 20px; border-radius: 5px; background-color: #f9f9f9; }
        .card p { font-size: 1.1em; margin-bottom: 10px; }
        .btn { padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 15px; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-warning { background-color: #ffc107; color: black; margin-left: 10px; }
    </style>
</head>
<body>

    <h1>Картка користувача</h1>

    <div class="card">
        <p><strong>ID в базі:</strong> {{ $user->id }}</p>
        <p><strong>Ім'я:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Дата реєстрації:</strong> {{ $user->created_at->format('d.m.Y H:i') }}</p>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-secondary">Назад до таблиці</a>
    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Редагувати профіль</a>

</body>
</html>