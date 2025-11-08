<?php
include '../db.php';
$id = intval($_GET['id']);
$conn->query("DELETE FROM products WHERE id=$id");
header("Location: index.php");
exit;
?>
