<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warung Babe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            background-color: #00880F;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 400px;
        }

        .logo h1 {
            color: #00880F;
            text-align: center;
            margin-bottom: 30px;
        }

        .btn-login {
            background-color: #00880F;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 8px;
        }

        .btn-login:hover {
            background-color: #006b0c;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <h1>Warung Babe</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="namauser" class="form-label">Username</label>
                <input id="namauser" type="text" class="form-control" name="namauser" value="{{ old('namauser') }}"
                    required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" class="btn btn-login">Masuk</button>
        </form>
    </div>
</body>

</html>