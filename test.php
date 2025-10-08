<?php
include_once __DIR__ . "/include/dbconnection.php";

if (isset($conn)) {
    echo "✅ Database Connected Successfully";
} else {
    echo "❌ Database Connection Failed";
}
?>
