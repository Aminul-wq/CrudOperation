<?php
$mysqli = new mysqli("localhost", "root", "", "crud_operation");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
