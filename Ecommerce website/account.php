<?php
session_start();
$errors = [];
$success = "";

function old($name){
    return $_POST[$name] ?? '';
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Account</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-body">

<?php

if(!isset($_SESSION['email'])){

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if(empty($email))
$errors['email']="Email required";

elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
$errors['email']="Invalid email format";

if(empty($password))
$errors['password']="Password required";

elseif(strlen($password)<6)
$errors['password']="Password must be at least 6 chars";

if(empty($errors)){
$_SESSION['email']=$email;
header("Location: products.php");
exit;
}
}
?>

<h3 class="text-center mb-4">Login</h3>

<form method="POST">

<div class="form-group">
<label>Email</label>
<input type="text" name="email" value="<?= old('email') ?>" class="form-control">
<small class="text-danger"><?= $errors['email'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" class="form-control">
<small class="text-danger"><?= $errors['password'] ?? '' ?></small>
</div>

<button class="btn btn-dark btn-block">Login</button>
</form>

<?php
} else {

if($_SERVER["REQUEST_METHOD"]=="POST"){

$username = trim($_POST['username']);
$password = trim($_POST['password']);
$email    = trim($_POST['email']);
$phone    = trim($_POST['phone']);
$facebook = trim($_POST['facebook']);
$twitter  = trim($_POST['twitter']);
$instagram= trim($_POST['instagram']);

if(!preg_match("/^[a-zA-Z0-9]{3,20}$/",$username))
$errors['username']="3-20 letters or numbers only";

if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/",$password))
$errors['password']="Weak password";

if(!filter_var($email,FILTER_VALIDATE_EMAIL))
$errors['email']="Invalid email";

if(!preg_match("/^01[0125][0-9]{8}$/",$phone))
$errors['phone']="Invalid Egyptian phone";

if(!filter_var($facebook,FILTER_VALIDATE_URL) || strpos($facebook,"facebook.com")==false)
$errors['facebook']="Invalid Facebook URL";

if(!filter_var($twitter,FILTER_VALIDATE_URL) || strpos($twitter,"twitter.com")==false)
$errors['twitter']="Invalid Twitter URL";

if(!filter_var($instagram,FILTER_VALIDATE_URL) || strpos($instagram,"instagram.com")==false)
$errors['instagram']="Invalid Instagram URL";

if(empty($errors)){
$_SESSION['username']=$username;
$_SESSION['phone']=$phone;
$_SESSION['facebook']=$facebook;
$_SESSION['twitter']=$twitter;
$_SESSION['instagram']=$instagram;

$success="Profile saved successfully!";
}
}
?>

<h3 class="text-center mb-4">Complete Profile</h3>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Username</label>
<input name="username" value="<?= old('username') ?>" class="form-control">
<small class="text-danger"><?= $errors['username'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" class="form-control">
<small class="text-danger"><?= $errors['password'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Email</label>
<input name="email" value="<?= old('email') ?>" class="form-control">
<small class="text-danger"><?= $errors['email'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Phone</label>
<input name="phone" value="<?= old('phone') ?>" class="form-control">
<small class="text-danger"><?= $errors['phone'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Facebook URL</label>
<input name="facebook" value="<?= old('facebook') ?>" class="form-control">
<small class="text-danger"><?= $errors['facebook'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Twitter URL</label>
<input name="twitter" value="<?= old('twitter') ?>" class="form-control">
<small class="text-danger"><?= $errors['twitter'] ?? '' ?></small>
</div>

<div class="form-group">
<label>Instagram URL</label>
<input name="instagram" value="<?= old('instagram') ?>" class="form-control">
<small class="text-danger"><?= $errors['instagram'] ?? '' ?></small>
</div>

<button class="btn btn-success btn-block">Save Profile</button>
</form>

<?php } ?>

</div>
</div>
</div>
</div>
</div>

</body>
</html>
