<?php

$conn = mysqli_connect("localhost", "sepehr", "sepehr", "sepehr");

if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error;
}