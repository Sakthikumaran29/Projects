<?php
session_start();
require('config.php');
$errormsg = "";
if (isset($_POST['email'])) {

  $email = stripslashes($_REQUEST['email']);
  $email = mysqli_real_escape_string($con, $email);
  $password = stripslashes($_REQUEST['password']);
  $password = mysqli_real_escape_string($con, $password);
  $query = "SELECT * FROM `users` WHERE email='$email'and password='" . md5($password) . "'";
  $result = mysqli_query($con, $query) or die(mysqli_error($con));
  $rows = mysqli_num_rows($result);
  if ($rows == 1) {
    $_SESSION['email'] = $email;
    header("Location: index.php");
  } else {
    $errormsg  = "Wrong";
  }
} else {
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Login</title>

  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
 <style>
  * {
    box-sizing: border-box;
  }

  body {
    background: #f5f5f5;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .login-form {
    width: 100%;
    max-width: 360px;
    padding: 15px;
    font-size: 15px;
  }

  .login-form form {
    background: #fff;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
    padding: 25px;
    border-radius: 8px;
    border: 1px solid #ddd;
  }

  .login-form h2 {
    color: #636363;
    margin-bottom: 10px;
    text-align: center;
  }

  .hint-text {
    color: #999;
    text-align: center;
    margin-bottom: 20px;
  }

  .form-control {
    height: 45px;
    font-size: 16px;
  }

  .btn {
    height: 45px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 4px;
  }

  /* ============================= */
  /* MOBILE – PORTRAIT */
  /* ============================= */
  @media (max-width: 576px) and (orientation: portrait) {
    body {
      align-items: flex-start;
      padding-top: 40px;
    }

    .login-form {
      max-width: 95%;
    }
  }

  /* ============================= */
  /* MOBILE – LANDSCAPE */
  /* ============================= */
  @media (max-width: 768px) and (orientation: landscape) {
    body {
      padding: 20px;
    }

    .login-form {
      max-width: 420px;
    }
  }
</style>

</head>

<body>
  <div class="login-form">
    <form action="" method="POST" autocomplete="off">
      <h2 class="text-center">E.T.S</h2>
      <p class="hint-text">Login Panel</p>
      <div class="form-group">
        <input type="text" name="email" class="form-control" placeholder="Email" required="required">
      </div>
      <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Password" required="required">
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-success btn-block" style="border-radius:0%;">Login</button>
      </div>
      <div class="clearfix">
        <label class="float-left form-check-label"><input type="checkbox"> Remember me</label>
        
      </div>
    </form>
    <p class="text-center">Don't have an account?<a href="register.php" class="text-danger"> Register Here</a></p>
  </div>
</body>
<!-- Bootstrap core JavaScript -->
<script src="js/jquery.slim.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- Menu Toggle Script -->
<script>
  $("#menu-toggle").click(function(e) {
    e.preventDefault();
    $("#wrapper").toggleClass("toggled");
  });
</script>
<script>
  feather.replace()
</script>

</html>