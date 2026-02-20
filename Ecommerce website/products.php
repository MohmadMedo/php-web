<?php session_start(); ?>

<?php
$products = [
"Phone" => [
    "price" => 6200,
    "img" => "img/pexels-pixabay-265658.jpg",
    "desc" => "Good phone"
],
"Laptop" => [
    "price" => 15000,
    "img" => "img/pexels-jibarofoto-2148216.jpg",
    "desc" => "Fast laptop"
],
"Headphone" => [
    "price" => 800,
    "img" => "img/pexels-vovaflame-12123393.jpg",
    "desc" => "Clear sound"
],
"Watch" => [
    "price" => 1200,
    "img" => "img/pexels-pratik-prasad-3736245-11700618.jpg",
    "desc" => "Smart watch"
],
"Keyboard" => [
    "price" => 500,
    "img" => "img/pexels-atahandemir-28842075.jpg",
    "desc" => "RGB keyboard"
],
"Mouse" => [
    "price" => 300,
    "img" => "img/pexels-jonathanborba-7006951.jpg",
    "desc" => "Gaming mouse"
],
];
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">
<div class="row">

<?php foreach($products as $product => $values): ?>

<div class="col-md-4 mb-4">
<div class="card">
<img src="<?= $values['img'] ?>" class="card-img-top">

<div class="card-body">
<h5><?= $product ?></h5>
<p><?= $values['desc'] ?></p>
<h6><?= $values['price'] ?> EGP</h6>
</div>

</div>
</div>

<?php endforeach; ?>

</div>
</div>

</body>
</html>
