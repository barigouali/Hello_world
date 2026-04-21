<?php
try {
    $access = new PDO(
        "mysql:host=localhost;dbname=my_shop;charset=utf8",
        "root",
        ""
    );
    $access->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}