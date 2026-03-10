<?php
  include("session.php");

  $exp_category_dc = mysqli_query($con, "SELECT expensecategory FROM expenses WHERE user_id='$userid' GROUP BY expensecategory");
  $exp_amt_dc = mysqli_query($con, "SELECT SUM(expense) AS total FROM expenses WHERE user_id='$userid' GROUP BY expensecategory");

  $exp_date_line = mysqli_query($con, "SELECT expensedate FROM expenses WHERE user_id='$userid' GROUP BY expensedate");
  $exp_amt_line = mysqli_query($con, "SELECT SUM(expense) AS total FROM expenses WHERE user_id='$userid' GROUP BY expensedate");

  $page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Expense Manager - Dashboard</title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="js/feather.min.js"></script>

<style>
/* =======================
   GENERAL
======================= */
body {
  overflow-x: hidden;
  background: #f8f9fa;
}

#wrapper {
  display: flex;
  width: 100%;
}

/* =======================
   SIDEBAR (DESKTOP)
======================= */
#sidebar-wrapper {
  width: 250px;
  min-height: 100vh;
  background: #fff;
  border-right: 1px solid #ddd;
}

#sidebar-wrapper .user {
  text-align: center;
  padding: 20px;
}

#sidebar-wrapper img {
  margin-bottom: 10px;
}

/* =======================
   PAGE CONTENT
======================= */
#page-content-wrapper {
  width: 100%;
  padding: 15px;
}

/* =======================
   DASHBOARD ICON GRID
======================= */
.dashboard-icons .col {
  min-width: 120px;
  margin-bottom: 15px;
}

/* =======================
   CHART FIX
======================= */
canvas {
  max-width: 100% !important;
  height: auto !important;
}

/* =======================
   MOBILE: HIDE SIDEBAR
======================= */
@media (max-width: 768px) {
  #sidebar-wrapper {
    display: none;
  }

  #page-content-wrapper {
    padding-bottom: 80px;
  }

  .dashboard-icons .col {
    flex: 0 0 50%;
    max-width: 50%;
  }
}

/* =======================
   MOBILE BOTTOM NAV
======================= */
.mobile-bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 60px;
  background: #ffffff;
  border-top: 1px solid #ddd;
  display: flex;
  justify-content: space-around;
  align-items: center;
  z-index: 1050;
}

.mobile-bottom-nav a {
  text-align: center;
  color: #6c757d;
  font-size: 12px;
  text-decoration: none;
}

.mobile-bottom-nav a span {
  display: block;
  margin: auto;
}

.mobile-bottom-nav a.active {
  color: #28a745;
}

@media (min-width: 769px) {
  .mobile-bottom-nav {
    display: none;
  }
}
</style>
</head>

<body>

<div class="d-flex" id="wrapper">

<!-- =======================
     SIDEBAR (DESKTOP)
======================= -->
<div id="sidebar-wrapper">
  <div class="user">
    <img src="<?= $userprofile ?>" class="img-fluid rounded-circle" width="100">
    <h6><?= $username ?></h6>
    <small><?= $useremail ?></small>
  </div>

  <div class="list-group list-group-flush">
    <a href="index.php" class="list-group-item list-group-item-action <?=($page=='index.php')?'active':''?>">Dashboard</a>
    <a href="add_expense.php" class="list-group-item list-group-item-action">Add Expense</a>
    <a href="soft.php" class="list-group-item list-group-item-action">Soft Copy</a>
    <a href="manage_expense.php" class="list-group-item list-group-item-action">Manage Expense</a>
    <a href="profile.php" class="list-group-item list-group-item-action">Profile</a>
    <a href="logout.php" class="list-group-item list-group-item-action">Logout</a>
  </div>
</div>

<!-- =======================
     PAGE CONTENT
======================= -->
<div id="page-content-wrapper">

<h4 class="mt-3">Dashboard</h4>

<div class="card mb-3">
  <div class="card-body">
    <div class="row dashboard-icons text-center">
      <div class="col">
        <a href="add_expense.php">
          <span data-feather="plus-circle"></span>
          <p>Add</p>
        </a>
      </div>
      <div class="col">
        <a href="soft.php">
          <span data-feather="file-text"></span>
          <p>Soft Copy</p>
        </a>
      </div>
      <div class="col">
        <a href="manage_expense.php">
          <span data-feather="dollar-sign"></span>
          <p>Manage</p>
        </a>
      </div>
      <div class="col">
        <a href="profile.php">
          <span data-feather="user"></span>
          <p>Profile</p>
        </a>
      </div>
    </div>
  </div>
</div>

<h5>Expense Reports</h5>
<div class="row">
  <div class="col-12 col-md-6 mb-3">
    <div class="card">
      <div class="card-body">
        <canvas id="expense_line"></canvas>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 mb-3">
    <div class="card">
      <div class="card-body">
        <canvas id="expense_category_pie"></canvas>
      </div>
    </div>
  </div>
</div>

</div>
</div>

<!-- =======================
     MOBILE BOTTOM NAV
======================= -->
<nav class="mobile-bottom-nav">
  <a href="index.php" class="<?=($page=='index.php')?'active':''?>">
    <span data-feather="home"></span>Home
  </a>
  <a href="add_expense.php">
    <span data-feather="plus-circle"></span>Add
  </a>
  <a href="soft.php">
    <span data-feather="file-text"></span>Bill
  </a>
  <a href="manage_expense.php">
    <span data-feather="dollar-sign"></span>Manage
  </a>
  <a href="profile.php">
    <span data-feather="user"></span>Profile
  </a>
</nav>

<script src="js/jquery.slim.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/Chart.min.js"></script>

<script>
feather.replace();
</script>

<script>
new Chart(document.getElementById('expense_category_pie'), {
  type: 'bar',
  data: {
    labels: [<?php while($a=mysqli_fetch_assoc($exp_category_dc)) echo '"'.$a['expensecategory'].'",'; ?>],
    datasets: [{
      data: [<?php while($b=mysqli_fetch_assoc($exp_amt_dc)) echo $b['total'].','; ?>],
      backgroundColor: '#28a745'
    }]
  }
});

new Chart(document.getElementById('expense_line'), {
  type: 'line',
  data: {
    labels: [<?php while($c=mysqli_fetch_assoc($exp_date_line)) echo '"'.$c['expensedate'].'",'; ?>],
    datasets: [{
      data: [<?php while($d=mysqli_fetch_assoc($exp_amt_line)) echo $d['total'].','; ?>],
      borderColor: '#007bff',
      fill: false
    }]
  }
});
</script>

</body>
</html>
