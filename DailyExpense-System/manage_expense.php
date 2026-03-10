<?php
include("session.php");
$currentPage = basename($_SERVER['PHP_SELF']);
$query = "SELECT *, DATE_FORMAT(expensedate, '%M %Y') AS period FROM expenses WHERE user_id = '$userid' ORDER BY expensedate DESC";
$exp_fetched = mysqli_query($con, $query);
$expenses = [];

while ($row = mysqli_fetch_assoc($exp_fetched)) {
    $period = $row['period'];
    $expenses[$period][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Expense Manager - Dashboard</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Feather JS for Icons -->
    <script src="js/feather.min.js"></script>

    <style>
/* Bottom Nav */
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
/* ===== MOBILE RESPONSIVE FIXES ===== */
@media (max-width: 768px) {

    /* Hide sidebar */
    #sidebar-wrapper {
        display: none;
    }

    /* Full width content */
    #page-content-wrapper {
        width: 100% !important;
        padding: 10px;
    }

    /* Table responsiveness */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        font-size: 14px;
        white-space: nowrap;
    }

    h3 {
        font-size: 18px;
    }

    .btn-sm {
        padding: 4px 6px;
        font-size: 12px;
    }
}
</style>

</head>

<body>

    <div class="d-flex" id="wrapper">

        <!-- Sidebar -->
        <div class="border-right" id="sidebar-wrapper">
            <div class="user">
                <img class="img img-fluid rounded-circle" src="<?php echo $userprofile ?>" width="120">
                <h5><?php echo $username ?></h5>
                <p><?php echo $useremail ?></p>
            </div>
            <div class="sidebar-heading">Management</div>
            <div class="list-group list-group-flush">
                <a href="index.php" class="list-group-item list-group-item-action"><span data-feather="home"></span> Dashboard</a>
                <a href="add_expense.php" class="list-group-item list-group-item-action "><span data-feather="plus-square"></span> Add Expenses</a>
                <a href="soft.php" class="list-group-item list-group-item-action"><span data-feather="plus-square"></span> Soft Copy</a>
                <a href="manage_expense.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="dollar-sign"></span> Manage Expenses</a>
            </div>
            <div class="sidebar-heading">Settings </div>
            <div class="list-group list-group-flush">
                <a href="profile.php" class="list-group-item list-group-item-action "><span data-feather="user"></span> Profile</a>
                <a href="logout.php" class="list-group-item list-group-item-action "><span data-feather="power"></span> Logout</a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">

            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">


                <button class="toggler" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto mt-2 mt-lg-0">
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="img img-fluid rounded-circle" src="<?php echo $userprofile ?>" width="25">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="profile.php">Your Profile</a>
                                <a class="dropdown-item" href="#">Edit Profile</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="logout.php">Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="container-fluid">
                <h3 class="mt-4 text-center">Manage Expenses</h3>
                <hr>
 
                <div class="row justify-content-center">

                    <div class="col-md-6">
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Expense Category</th>
                                    <th colspan="2">Action</th>
                                </tr>
                            </thead>

                             <tbody>
                <?php 
                $count = 1;
                foreach ($expenses as $month => $expense_list) {
                    $total = 0;

                    echo "<tr class='table-secondary font-weight-bold'><td colspan='6'>$month</td></tr>";

                    foreach ($expense_list as $row) {
                        $total += $row['expense'];
                ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo $row['expensedate']; ?></td>
                        <td><?php echo '$'.$row['expense']; ?></td>
                        <td><?php echo $row['expensecategory']; ?></td>
                        <td class="text-center">
                            <a href="add_expense.php?edit=<?php echo $row['expense_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                        </td>
                        <td class="text-center">
                            <a href="add_expense.php?delete=<?php echo $row['expense_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php 
                    } 
                ?>
                    <tr class="bg-light font-weight-bold">
                        <td colspan="2" class="text-right">Total for <?= $month ?>:</td>
                        <td colspan="4"><?php echo '$'.$total; ?></td>
                    </tr>
                <?php 
                } 
                ?>
            </tbody>
                        </table>
                      </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- /#page-content-wrapper -->

    </div>
    <!-- /#wrapper -->
<nav class="mobile-bottom-nav">
  <a href="index.php" class="<?= ($currentPage=='index.php')?'active':'' ?>">
    <span data-feather="home"></span>
    Home
  </a>

  <a href="add_expense.php" class="<?= ($currentPage=='add_expense.php')?'active':'' ?>">
    <span data-feather="plus-circle"></span>
    Add
  </a>

  <a href="soft.php" class="<?= ($currentPage=='soft.php')?'active':'' ?>">
    <span data-feather="file-text"></span>
    Bill
  </a>

  <a href="manage_expense.php" class="<?= ($currentPage=='manage_expense.php')?'active':'' ?>">
    <span data-feather="dollar-sign"></span>
    Manage
  </a>

  <a href="profile.php" class="<?= ($currentPage=='profile.php')?'active':'' ?>">
    <span data-feather="user"></span>
    Profile
  </a>
</nav>
    <!-- Bootstrap core JavaScript -->
    <script src="js/jquery.slim.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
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

</body>

</html>