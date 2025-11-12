<?php
session_start();

require "connection.php";

if (isset($_SESSION["u"])) {
?>
    <script>
        window.location = "dashboard.php";
    </script>
<?php
} else {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>ANANDA PRINTERS - Login</title>
        <link rel="stylesheet" href="bootstrap.css">
        <link rel="stylesheet" href="style.css">
        <link rel="icon" type="image/png" href="img/icon.png">
        <style>
            body {
                background: linear-gradient(135deg, #2c3e50, #4b6584);
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                font-family: "Poppins", sans-serif;
            }

            .login-box {
                background-color: #ffffff;
                border-radius: 15px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                padding: 40px 35px;
                width: 100%;
                max-width: 400px;
                animation: fadeIn 0.8s ease-in-out;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .login-box img.logo {
                display: block;
                margin: 0 auto 15px auto;
                width: 90px;
                height: auto;
            }

            .login-box h2 {
                text-align: center;
                margin-bottom: 25px;
                font-weight: 600;
                color: #333;
            }

            .input-group-text {
                background-color: #f1f1f1;
                border: none;
            }

            .form-control {
                border-left: none;
                border-radius: 0 8px 8px 0;
            }

            .input-group {
                border: 1px solid #ddd;
                border-radius: 8px;
                overflow: hidden;
            }

            .login-btn {
                border-radius: 25px;
                background-color: #3676d1;
                border: none;
                width: 100%;
                height: 45px;
                font-size: 18px;
                font-weight: 500;
                transition: background-color 0.3s ease;
            }

            .login-btn:hover {
                background-color: #2859a5;
            }

            .developer-tagline {
                text-align: center;
                margin-top: 25px;
                font-size: 14px;
                color: #777;
            }

            .developer-tagline img {
                width: 80px;
                height: auto;
                margin-left: 8px;
                vertical-align: middle;
            }
        </style>
    </head>

    <body>

        <div class="login-box">
            <img src="img/logo.png" alt="Company Logo" class="logo">
            <h2>Login</h2>

            <div class="mb-3 input-group">
                <span class="input-group-text">
                    <img src="img/user20.png" alt="User Icon">
                </span>
                <input id="un" type="text" placeholder="Username" class="form-control">
            </div>

            <div class="mb-3 input-group">
                <span class="input-group-text">
                    <img src="img/passwrd20.png" alt="Password Icon">
                </span>
                <input id="pw" type="password" placeholder="Password" class="form-control">
            </div>

            <div class="mt-4">
                <button onclick="userlogin();" type="button" class="btn btn-primary login-btn">Login</button>
            </div>

            <div class="developer-tagline">
                System developed by <strong>Dixpex IT Solutions</strong> &copy; 2025
            </div>
        </div>

        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="script.js"></script>
    </body>

    </html>

<?php
}
