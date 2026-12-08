<!DOCTYPE html>
<html>
<head>
    <title>Login FashionStore</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #e8f0fe;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: white;
            width: 350px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #0c2461;
        }

        p {
            text-align: center;
            color: gray;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0c2461;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #091c4b;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>Bloom & Be</h2>
    <p>Silakan login ke akun Anda</p>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form action="/login" method="POST">

        @csrf

        <input type="email"
               name="email"
               placeholder="Masukkan Email"
               value="{{ old('email') }}"
               required>

        <input type="password"
               name="password"
               placeholder="Masukkan Password"
               required>

        <button type="submit">LOGIN</button>

    </form>

</div>

</body>
</html>