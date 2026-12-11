<?php
session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();

/*
|--------------------------------------------------------------------------
| MySQL Config for Docker
|--------------------------------------------------------------------------
| IMPORTANT:
| If your docker-compose MySQL service name is "db", keep $host = "db";
| If service name is "mysql", change to $host = "mysql";
*/

require_once __DIR__ . '/../config/database.php';

$error = "";

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

try {
    $pdo = getPDO();
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $pass = trim($_POST["password"] ?? "");

    if ($email === "" || $pass === "") {
        $error = "Please enter email and password.";
    } else {
        $sql = "SELECT * FROM admin_users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":email" => $email
        ]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($pass, $admin["password"])) {
            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_name"] = $admin["name"];
            $_SESSION["admin_email"] = $admin["email"];
            setcookie("remember_email", "", time() - 3600, "/");
            header("location: /dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - ActionLogisco</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background:
                radial-gradient(circle at 20% 20%, rgba(249, 115, 22, 0.18), transparent 300px),
                radial-gradient(circle at 80% 12%, rgba(14, 165, 233, 0.16), transparent 280px),
                linear-gradient(135deg, #101828 0%, #182230 52%, #0f172a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            color: #101828;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.8), transparent);
        }

        .login-box {
            position: relative;
            width: 420px;
            max-width: 100%;
            background: #ffffff;
            padding: 34px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 8px;
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.32);
        }

        .brand {
            margin-bottom: 28px;
        }

        .brand h1 {
            margin: 0;
            font-size: 30px;
            color: #101828;
            letter-spacing: 0;
        }

        .brand span {
            color: #f97316;
        }

        .brand p {
            margin: 10px 0 0;
            color: #667085;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #344054;
            font-weight: 800;
            font-size: 13px;
        }

        input {
            width: 100%;
            min-height: 46px;
            padding: 12px 14px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 15px;
            outline: none;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }

        input:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.14);
        }

        button {
            width: 100%;
            min-height: 46px;
            padding: 13px 14px;
            border: none;
            border-radius: 8px;
            background: #f97316;
            color: white;
            font-weight: 850;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 12px 22px rgba(249, 115, 22, 0.24);
            transition: transform 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
        }

        button:hover {
            background: #ea580c;
            transform: translateY(-1px);
            box-shadow: 0 16px 28px rgba(249, 115, 22, 0.3);
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border: 1px solid #fecdca;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: bold;
        }

        .demo {
            margin-top: 16px;
            padding: 12px;
            background: #f9fafb;
            border: 1px solid #eef2f6;
            border-radius: 8px;
            color: #475467;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-box {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="brand">
        <h1><span>ActionL</span>ogisco</h1>
        <p>Admin Login</p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input 
            type="email" 
            name="email" 
            placeholder="Enter email"
            required
        >

        <label>Password</label>
        <input 
            type="password" 
            name="password" 
            placeholder="Enter password"
            required
        >

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
