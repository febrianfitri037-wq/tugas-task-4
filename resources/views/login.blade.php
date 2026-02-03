<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            background: linear-gradient(to bottom right, #69b7ff, #a8dcff);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            padding: 25px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #0077cc;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            border-radius: 6px;
            border: 1px solid #bcd2e6;
        }

        button {
            width: 100%;
            margin-top: 12px;
            padding: 10px;
            background: #0077cc;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #005fa3;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .divider {
            text-align: center;
            margin: 25px 0 10px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

    <div class="login-box">

        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <!-- Login Siswa -->
        <h2>Login Siswa</h2>
        <form action="/login-siswa" method="POST" autocomplete="off">
            @csrf
            <input type="text" name="username" placeholder="Username siswa" required>
            <input type="password" name="password" placeholder="Password siswa" required>
            <button type="submit">Login Siswa</button>
        </form>

        <div class="divider">— atau —</div>

        <!-- Login Admin -->
        <h2>Login Admin</h2>
        <form action="/login-admin" method="POST" autocomplete="off">
            @csrf
            <input type="text" name="username" placeholder="Username admin" required>
            <input type="password" name="password" placeholder="Password admin" required>
            <button type="submit">Login Admin</button>
        </form>

    </div>

</body>
</html>
