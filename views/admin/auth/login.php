<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: flex-start; 
            padding-top: 80px; 
            min-height: 100vh;
        }

        .login-container {
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 350px; 
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: #009688;
            font-size: 1.5rem; 
        }

        .login-container form {
            display: flex;
            flex-direction: column;
        }

        .login-container label {
            text-align: left;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border 0.3s;
        }

        .login-container input:focus {
            border-color: #009688;
            outline: none;
        }

        .login-container button {
            padding: 10px;
            background: #009688;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .login-container button:hover {
            background: #00796b;
        }

        .login-container .error {
            color: #d32f2f;
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Đăng nhập Admin</h2>
        <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <label>Tài khoản</label>
            <input type="text" name="username" required placeholder="Nhập tài khoản">

            <label>Mật khẩu</label>
            <input type="password" name="password" required placeholder="Nhập mật khẩu">

            <button type="submit">Đăng nhập</button>
        </form>
    </div>
</body>
</html>
