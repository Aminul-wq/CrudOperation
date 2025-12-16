<?php
// Include the database connection file
require_once("dbConnection.php");

// Get id from URL parameter
$id = $_GET['id'];

// Select data associated with this particular id
$result = mysqli_query($mysqli, "SELECT * FROM users WHERE id = $id");

// Fetch the next row of a result set as an associative array
$resultData = mysqli_fetch_assoc($result);

$name = $resultData['name'];
$age = $resultData['age'];
$email = $resultData['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - CRUD Operations</title>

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

        .form-table input[type="hidden"] {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>✏️ Edit User</h2>

        <div class="home-link">
            <a href="crud_operation.php">← Back to User Data</a>
        </div>

        <form name="edit" method="post" action="editAction.php">
            <table class="form-table">
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required></td>
                </tr>
                <tr>
                    <td>Age</td>
                    <td><input type="text" name="age" value="<?php echo htmlspecialchars($age); ?>" required></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>" required></td>
                </tr>
                <tr>
                    <td><input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>"></td>
                    <td><input type="submit" name="update" value="Update User"></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
