<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input[type=text],
        input[type=password] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        input[type=text]:focus,
        input[type=password]:focus {
            border-color: #04AA6D;
            outline: none;
        }

        input[type=submit] {
            width: 100%;
            background-color: #04AA6D;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        input[type=submit]:hover {
            background-color: #03975f;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .form-links {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 14px;
        }

        .form-links a {
            color: #04AA6D;
            text-decoration: none;
            transition: color 0.3s;
        }

        .form-links a:hover {
            color: #03975f;
        }

        @media (max-width: 480px) {
            .container {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Login</h1>
        <form method="post" action="<?= base_url('user/login_user') ?>">
            <label for="email">Email</label>
            <?php echo validation_errors(); ?>
            <input type="text" id="email" name="email" placeholder="Enter your email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">

            <input type="submit" value="Login">

            <div class="form-links">
                <a href="<?= base_url('user/forgot_password') ?>">Forgot Password?</a>
                <a href="<?= base_url('user/signup') ?>">Signup</a>
            </div>
        </form>
    </div>

</body>

</html>
