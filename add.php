<?php
// Include database connection if needed, but since this is just the form, it might not be necessary here.
// If addAction.php handles the insertion, no need for DB connection in this file.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User - CRUD Operations</title>

    <style>
        /* --- General Setup --- */
        body {
            font-family: Arial, sans-serif;
            background-color: #F4F7F9; /* Light background for professionalism */
            padding: 20px;
            margin: 0;
        }

        .container {
            max-width: 600px; /* Smaller container for the form */
            margin: 0 auto;
            background-color: #FFFFFF;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* Soft shadow */
        }

        h2 {
            color: #4B0082; /* Primary color */
            margin-bottom: 25px;
            border-bottom: 2px solid #EEE;
            padding-bottom: 10px;
            font-size: 1.8em;
        }

        /* --- Home Link --- */
        .home-link {
            margin-bottom: 20px;
        }

        .home-link a {
            color: #008080; /* Teal/Secondary color */
            text-decoration: none;
            font-weight: bold;
        }

        .home-link a:hover {
            text-decoration: underline;
        }

        /* --- Form Styling --- */
        form {
            margin-top: 20px;
        }

        .form-table {
            width: 100%;
            border-collapse: collapse;
        }

        .form-table td {
            padding: 10px 0;
        }

        .form-table td:first-child {
            width: 120px; /* Label width */
            font-weight: bold;
            color: #333;
        }

        .form-table input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1em;
            box-sizing: border-box;
        }

        .form-table input[type="text"]:focus {
            border-color: #4B0082;
            outline: none;
        }

        .form-table input[type="submit"] {
            padding: 10px 20px;
            background-color: #008080; /* Teal/Secondary color */
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-table input[type="submit"]:hover {
            background-color: #006666;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>➕ Add New User</h2>

        <div class="home-link">
            <a href="crud_operation.php">← Back to User Data</a>
        </div>

        <form action="addAction.php" method="post" name="add">
            <table class="form-table">
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="name" required></td>
                </tr>
                <tr>
                    <td>Age</td>
                    <td><input type="text" name="age" required></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="text" name="email" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" name="submit" value="Add User"></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
