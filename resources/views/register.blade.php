<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #fff;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-size: 14px;
            color: #444;
        }

        input[type="text"],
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

        .error {
            background-color: #fdecea;
            color: #c62828;
            padding: 10px;
            font-size: 14px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #000;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        @if(session('error'))
            <p class="error">
                {{ session('error') }}
            </p>
        @endif

        <h1>Pendaftaran Akun Baru</h1>

        <form action="/register/submit" method="POST">
            @csrf
            <label for="name">Username:</label>
            <input type="text" name="name" placeholder="Masukan nama..." required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" placeholder="Masukan email..." required>
            
            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="Masukan password..." required>
            
            <button type="submit">Daftar</button>

            <a href="/login" class="back-link">Kembali ke Login</a>
        </form>
    </div>

</body>
</html>
