<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f8fa;
            margin: 0;
            padding: 0;
        }

        form {
            background: #fff;
            max-width: 500px;
            margin: 60px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #222;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff4b5c;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
        }

        button:hover {
            background: #e04352;
        }

        #result {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
        }

        p {
            text-align: center;
        }

        a {
            color: #ff4b5c;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php include "signup-login.php"; ?>

<form method="post" enctype="multipart/form-data" id="form">
    <h1>Sign Up</h1>
    <input type="text" name="name" id="name" placeholder="Enter Your Name" required>
    <input type="email" name="email" id="email" placeholder="Enter Your Email" required>
    <input type="text" name="number" id="number" placeholder="923XXXXXXXXX" pattern="[0-9]{12}" required>
    <input type="password" name="password" id="password" placeholder="Enter Password" required>
    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
    <input type="file" id="picture" name="picture" required>
    <button type="submit" id="submit">Submit</button>
    <p id="result"></p>
</form>
<p>Already have account? <a href="login.php">Login</a></p>
<script>
$(document).ready(function() {
    $('#form').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: 'backenedSignup.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#result').css("color", "green").html(response);
            }
        });
    });
});
</script>

</body>
</html>