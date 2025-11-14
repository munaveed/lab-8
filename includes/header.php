<?php 
// includes/header.php

if (!isset($title)) {
    $title = 'Default Page';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Example - <?php echo $title ?></title>
    <link href="./css/bootstrap.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet"> 
</head>
<body>
    <div class="container">