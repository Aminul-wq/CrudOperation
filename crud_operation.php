<?php
// Ensure you are using mysqli objects correctly. 
// $mysqli is assumed to be your connection object established in dbConnection.php
include "dbConnection.php";

// Fetch data from the database
// Note: In a real app, use prepared statements for security, especially if using user input.
$result = $mysqli->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Operations - User Data</title>

    <style>
        /* --- General Setup --- */
        body {
            font-family: Arial, sans-serif;
            background-color: #F4F7F9; /* Light background for professionalism */
            padding: 20px;
            margin: 0;
        }

        .container {
            max-width: 1000px; /* Wider container for the table */
            margin: 0 auto;
            background-color: #FFFFFF;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* Soft shadow */
        }

        h2 {
            color: #4B0082; /* Primary color from index.php */
            margin-bottom: 25px;
            border-bottom: 2px solid #EEE;
            padding-bottom: 10px;
            font-size: 1.8em;
        }

        /* --- Add New Data Button (CTA) --- */
        .cta-section {
            text-align: right; /* Align button to the right for common UI practice */
            margin-bottom: 20px;
        }

        .add-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #008080; /* Teal/Secondary color */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .add-button:hover {
            background-color: #006666;
        }

        /* --- Data Table Styling --- */
        .data-table {
            width: 100%;
            border-collapse: collapse; /* Remove double lines */
            margin-top: 15px;
            border: 1px solid #ddd;
            border-radius: 8px; /* Apply rounded corners to the table container */
            overflow: hidden; /* Ensures rounded corners clip internal content */
        }

        /* Table Header */
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #EAEAEA;
        }

        .data-table th {
            background-color: #4B0082; /* Primary color for header */
            color: white;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 0.5px;
        }

        /* Zebra Striping (Alternating row colors) */
        .data-table tbody tr:nth-child(even) {
            background-color: #F8F8F8;
        }
        
        /* Hover Effect for Rows */
        .data-table tbody tr:hover {
            background-color: #E6F3FF; /* Light blue on hover */
            cursor: default;
        }
        
        /* --- Action Links --- */
        .action-links a {
            text-decoration: none;
            margin-right: 10px;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            white-space: nowrap; /* Keep links on one line */
            transition: opacity 0.2s ease;
        }

        .action-links .edit-link {
            color: #007BFF;
            border: 1px solid #007BFF;
        }

        .action-links .delete-link {
            color: #DC3545;
            border: 1px solid #DC3545;
        }

        .action-links .edit-link:hover,
        .action-links .delete-link:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>📊 User Data Management</h2>

        <div class="cta-section">
            <a href="add.php" class="add-button">
                + Add New User
            </a>
        </div>

        <table class='data-table'>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Use num_rows to check if results exist
                if ($result && $result->num_rows > 0) {
                    // Fetch the next row of a result set as an associative array
                    while ($res = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".htmlspecialchars($res['name'])."</td>";
                        echo "<td>".htmlspecialchars($res['age'])."</td>";
                        echo "<td>".htmlspecialchars($res['email'])."</td>";
                        echo "<td class='action-links'>
                                <a href=\"edit.php?id=".htmlspecialchars($res['id'])."\" class='edit-link'>Edit</a>
                                <a href=\"delete.php?id=".htmlspecialchars($res['id'])."\" 
                                    class='delete-link' 
                                    onClick=\"return confirm('Are you sure you want to delete ".htmlspecialchars($res['name'])."?')\">Delete</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center; padding: 20px; color: #888;'>No users found in the database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
