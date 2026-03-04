<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати користувача</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 10px 15px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; cursor: pointer; border: none; }
        .btn-success { background-color: #28a745; }
        .btn-secondary { background-color: #6c757d; margin-left: 10px; }
        .error { color: #dc3545; font-size: 0.9em; margin-top: 5px; display: block; }
    </style>
</head>
<body>

    <h1>Створення нового користувача</h1>

    <form action="{{ route('users.store') }}" method="POST">
        
        @csrf

        <div class="form-group">
            <label for="name">Ім'я:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Електронна пошта:</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Пароль (мінімум 8 символів):</label>
            <input type="password" name="password" id="password">
            @error('password')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Зберегти</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Скасувати</a>
    </form>

</body>
</html>