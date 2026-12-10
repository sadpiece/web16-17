<?php
$db = mysqli_connect("localhost", "root", "", "shop_db");

if (!$db) {
    die("Помилка підключення до MySQL: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");