<?php
session_start();
include "lang/en.php";

// Load Language
$lang_file = isset($_GET['lang']) ? $_GET['lang'] : 'en';
include "lang/$lang_file.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Memphis Software</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Professional company website">

    <link rel="stylesheet" href="css/style.css">
    <script defer src="js/main.js"></script>
</head>

<body>
<header class="header">
    <div class="container">
        <div class="logo">
            <a href="index.php">Memphis Software</a>
        </div>
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="index.php" class="nav-btn">Home</a></li>
                <li><a href="about.php" class="nav-btn">About</a></li>
                <li><a href="services.php" class="nav-btn">Services</a></li>
                <li><a href="pricings.php" class="nav-btn">Pricings</a></li>
                <li><a href="contact.php" class="nav-btn">Contact</a></li>
            </ul>
            <div class="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
        <div><a href="?lang=en">EN</a> | <a href="?lang=fr">FR</a> </div>
</div>
</header>