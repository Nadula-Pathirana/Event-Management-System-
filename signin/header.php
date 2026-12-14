<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>testing</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Navbar container */
        .navbar {
            background-color: #333;
            overflow: hidden;
        }

        /* Navbar links */
        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        /* Hover effect */
        .navbar a:hover {
            background-color: #575757;
        }

        .signin-container {
            background: white;
            padding: 40px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 300px;
            margin: 100px auto;
        }

        .signin-container h2 {
            text-align: center;
            margin-bottom: 24px;
        }

        .signin-container input[type="text"],
        .signin-container input[type="email"],
        .signin-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .signin-container button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .signin-container button:hover {
            background-color: #0056b3;
        }

        .signin-container .links {
            text-align: center;
            margin-top: 12px;
        }

        .signin-container .links a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .signin-container .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <!-- <a href="#">About</a>
        <a href="#">Services</a> -->
        <a style="float:right" href="login.php">login</a>
    </div>
    <div>