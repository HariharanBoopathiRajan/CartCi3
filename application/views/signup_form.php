<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #e8f4fd; /* light sky-blue background */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        h1 {
            text-align: center;
            color: #0288d1; /* sky-blue heading */
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #0288d1;
            font-weight: bold;
        }

        input[type=text],
        input[type=password],
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #b3d9ff;
            border-radius: 6px;
            font-size: 16px;
        }

        input[type=text]:focus,
        input[type=password]:focus {
            border-color: #0288d1;
            outline: none;
            box-shadow: 0 0 5px rgba(2, 136, 209, 0.3);
        }

        input[type=submit] {
            width: 100%;
            background-color: #0288d1;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type=submit]:hover {
            background-color: #026ca0;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .form-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .form-footer a {
            color: #0288d1;
            text-decoration: none;
            font-weight: bold;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Signup</h1>
        <div class="error"><?php echo validation_errors(); ?></div>
        <form method="post" action="<?= base_url('user/submit') ?>">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Your Name" required>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Your Email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Your Password" required>

            <input type="submit" value="Signup">

            <div class="form-footer">
                Already have an account? <a href="<?= base_url('user/login') ?>">Login</a>
            </div>
        </form>
    </div>
</body>

</html>
