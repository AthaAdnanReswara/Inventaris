<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }  

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 380px;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-weight: 600;
        }

        label {
            display: block;
            margin-top: 15px;
            font-size: 14px;
            color: #444;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background: #fafafa;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #888;
            background: #fff;
            outline: none;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #555;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #333;
        }

        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        .success {
            background-color: #e6f4ea;
            color: #2e7d32;
        }

        .error {
            background-color: #fdecea;
            color: #c62828;
        }

        .register-link {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }

        .register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <p class="message success">
                {{ session('success') }}
            </p>
        @endif

        @if(session('error'))
            <p class="message error">
                {{ session('error') }}
            </p>
        @endif

        <h1>Login</h1>

        <form action="/login/submit" method="POST">
            @csrf
            <label for="email">Email:</label>
            <input type="email" name="email" placeholder="Masukkan email..." required>

            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="Masukkan password..." required>

            <button type="submit">Login</button>

            <a href="register" class="register-link">Register</a>
        </form>
    </div>
</body>
</html>
