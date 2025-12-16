<?php
// Include the database connection file
require_once("dbConnection.php");

// Get id parameter value from URL
$id = $_GET['id'];

// Fetch user data for confirmation
$result = mysqli_query($mysqli, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

$message = "";
$link = "";

if (!$user) {
    $message = "<div class='error-message'>❌ User not found.</div>";
    $link = "<a href='crud_operation.php' class='back-link'>← Back to User Data</a>";
} else {
    if (isset($_POST['confirm_delete'])) {
        // Delete row from the database table
        $deleteResult = mysqli_query($mysqli, "DELETE FROM users WHERE id = $id");
        
        if ($deleteResult) {
            $message = "<div class='success-message'>✅ User deleted successfully!</div>";
            $link = "<a href='crud_operation.php' class='view-link'>View User Data</a>";
        } else {
            $message = "<div class='error-message'>❌ Error deleting user.</div>";
            $link = "<a href='crud_operation.php' class='back-link'>← Back to User Data</a>";
        }
    } else {
        // Show confirmation form
        $confirmationForm = "
            <div class='confirmation-message'>
                <p>Are you sure you want to delete the user <strong>" . htmlspecialchars($user['name']) . "</strong>?</p>
                <form method='post' style='display: inline;'>
                    <input type='hidden' name='confirm_delete' value='1'>
                    <button type='submit' class='delete-button'>Yes, Delete</button>
                </form>
                <a href='crud_operation.php' class='cancel-link'>Cancel</a>
            </div>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User - CRUD Operations</title>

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
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .confirmation-message {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .confirmation-message p {
            margin-bottom: 20px;
        }

        /* --- Button and Link Styling --- */
        .delete-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #dc3545; /* Red for delete */
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-right: 10px;
        }

        .delete-button:hover {
            background-color: #c82333;
        }

        .cancel-link, .back-link, .view-link {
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

        .cancel-link:hover, .back-link:hover, .view-link:hover {
            background-color: #006666;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>🗑️ Delete User</h2>
        <?php 
        if (isset($confirmationForm)) {
            echo $confirmationForm;
        } else {
            echo $message;
            echo $link;
        }
        ?>
    </div>
</body>
</html>
