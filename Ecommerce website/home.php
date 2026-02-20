<?php session_start(); ?>
<!DOCTYPE html>

<style>
.hero{
    height:90vh;
    background:url('img/pexels-matreding-11297769.jpg') center/cover no-repeat;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
    position:relative;
}

.hero::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.55);
}

.hero-content{
    position:relative;
    z-index:2;
}
</style>

<head>
<html>
    <title>My Store</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <span class="navbar-brand">Medo Store</span>

    <div>
        <a href="home.php" class="text-white mr-3">Home</a>
        <a href="products.php" class="text-white mr-3">All Products</a>
        <a href="account.php" class="text-white mr-3">Account</a>

        <?php if(isset($_SESSION['email'])): ?>
            <a href="logout.php" class="text-danger">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<div class="hero">
    <div class="hero-content">
        <h1 class="display-3 font-weight-bold">Welcome To Our Store</h1>
        <p class="lead">Best Products With Best Prices</p>
        <a href="products.php" class="btn btn-light btn-lg mt-3">Shop Now</a>
    </div>
</div>


</body>
</html>
