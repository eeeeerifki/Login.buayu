<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION["username"];

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Welcome</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, sans-serif;
            background: #f0f7ff;
        }

        .welcome {
            width: 400px;
            padding: 40px;
            text-align: center;
            background: white;
            border-radius: 24px;
            box-shadow: 0 12px 50px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin: 0 0 10px;
            color: #5768ea;
        }

        p {
            color: #747b92;
        }

        .logout {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            border-radius: 10px;
            background: #5768ea;
            color: white;
            text-decoration: none;
        }

    </style>

</head>

<body>

    <div class="welcome">

        <h1>Selamat Datang! 👋</h1>

        <p>
            Halo,
            <strong>
                <?php echo htmlspecialchars($username); ?>
            </strong>
        </p>

        <p>
            Kamu berhasil login.
        </p>

        <a
            class="logout"
            href="logout.php"
        >
            Logout
        </a>

    </div>

</body>

</html>