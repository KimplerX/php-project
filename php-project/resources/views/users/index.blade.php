<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список користувачів</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; }
        .btn-success { background-color: #28a745; margin-bottom: 10px; }
        .btn-info { background-color: #17a2b8; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-danger { background-color: #dc3545; border: none; cursor: pointer; padding: 6px 12px;}
        .actions { display: flex; gap: 5px; }
        .pagination { margin-top: 20px; }
    </style>
</head>
<body>

    <h1>Управління користувачами</h1>
    
    <a href="{{ route('users.create') }}" class="btn btn-success">Додати користувача</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="actions">
                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-info">Перегляд</a>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Редагувати</a>
                        
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Ви точно хочете видалити цього користувача?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $users->links() }}
    </div>

</body>
</html>