<?php
// Include the database connection file
require_once("dbConnection.php");

$message = "";
$link = "";

if (isset($_POST['update'])) {
    // Escape special characters in a string for use in an SQL statement
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $age = mysqli_real_escape_string($mysqli, $_POST['age']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);

    // Check for empty fields
    if (empty($name) || empty($age) || empty($email)) {
        $errors = [];
        if (empty($name)) {
            $errors[] = "Name field is empty.";
        }
        if (empty($age)) {
            $errors[] = "Age field is empty.";
        }
        if (empty($email)) {
            $errors[] = "Email field is empty.";
        }

        $message = "<div class='error-message'><ul>";
        foreach ($errors as $error) {
            $message .= "<li>$error</li>";
        }
        $message .= "</ul></div>";
        $link = "<a href='javascript:self.history.back();' class='back-link'>← Go Back</a>";
    } else {
        // Update the database table
        $result = mysqli_query($mysqli, "UPDATE users SET `name` = '$name', `age` = '$age', `email` = '$email' WHERE `id` = $id");

        // Display success message
        $message = "<div class='success-message'>✅ Data updated successfully!</div>";
        $link = "<a href='crud_operation.php' class='view-link'>View User Data</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Result - CRUD Operations</title>

    <style>
        /* --- General Setup --- */
        body {
            font-family: Arial, sans-serif;
            background-color: #F4F7F9; /* Light background for professionalism */
            padding: 20px;
            margin: 0;
        }

        .container {
            max-width: 600px; /* Smaller container for the message */
            margin: 0 auto;
            background-color: #FFFFFF;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* Soft shadow */
            text-align: center;
        }

        h2 {
            color: #4B0082; /* Primary color */
            margin-bottom: 25px;
            border-bottom: 2px solid #EEE;
            padding-bottom: 10px;
            font-size: 1.8em;
        }

        /* --- Message Styling --- */
        .success-message {
            color: #28a745; /* Green for success */
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .error-message {
            color: #dc3545; /* Red for errors */
            font-size: 1em;
            margin-bottom: 20px;
        }

        .error-message ul {
            list-style-type: none;
            padding: 0;
        }

        .error-message li {
            margin-bottom: 5px;
        }

        /* --- Link Styling --- */
        .back-link, .view-link {
            display: inline-block;
            padding: 10px 20px;
            background-color: #008080; /* Teal/Secondary color */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        .back-link:hover, .view-link:hover {
            background-color: #006666;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>✏️ Edit User Result</h2>
        <?php echo $message; ?>
        <?php echo $link; ?>
    </div>
</body>
</html>
