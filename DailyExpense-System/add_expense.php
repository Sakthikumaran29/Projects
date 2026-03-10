<?php
include("session.php");
$currentPage = basename($_SERVER['PHP_SELF']);
/* ---------- PHP LOGIC ---------- */
$update = false;
$del = false;
$expenseamount = "";
$expensedate = date("Y-m-d");
$expensecategory = "Entertainment";

if (isset($_GET['delete'])) {
    $del = true;
    $id = $_GET['delete'];

    $r = mysqli_query(
        $con,
        "SELECT * FROM expenses 
         WHERE user_id='$userid' AND expense_id='$id'"
    );

    if ($row = mysqli_fetch_assoc($r)) {
        $expenseamount = $row['expense'];
        $expensedate = $row['expensedate'];
        $expensecategory = $row['expensecategory'];
    }
}


if (isset($_POST['add'])) {
    $expenseamount = $_POST['expenseamount'];
    $expensedate = $_POST['expensedate'];
    $expensecategory = $_POST['expensecategory'];

    mysqli_query(
        $con,
        "INSERT INTO expenses (user_id, expense, expensedate, expensecategory)
         VALUES ('$userid','$expenseamount','$expensedate','$expensecategory')"
    );
    header("Location: add_expense.php");
    exit();
}

if (isset($_POST['update'])) {
    $id = $_GET['edit'];
    mysqli_query(
        $con,
        "UPDATE expenses SET expense='$expenseamount',
         expensedate='$expensedate',
         expensecategory='$expensecategory'
         WHERE user_id='$userid' AND expense_id='$id'"
    );
    header("Location: manage_expense.php");
    exit();
}

if (isset($_POST['delete'])) {
    $id = $_GET['delete'];
    $del=true;
    $expenseamount = $_POST['expenseamount'];
    $expensedate = $_POST['expensedate'];
    $expensecategory = $_POST['expensecategory'];

    $sql = "DELETE FROM expenses WHERE user_id='$userid' AND expense_id='$id'";
    if (mysqli_query($con, $sql)) {
        echo "Records were updated successfully.";
    } else {
        echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
    }
    header('location: manage_expense.php');
}

if (isset($_GET['edit'])) {
    $update = true;
    $id = $_GET['edit'];
    $r = mysqli_query($con, "SELECT * FROM expenses WHERE user_id='$userid' AND expense_id='$id'");
    if ($row = mysqli_fetch_assoc($r)) {
        $expenseamount = $row['expense'];
        $expensedate = $row['expensedate'];
        $expensecategory = $row['expensecategory'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Expense</title>

<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="js/feather.min.js"></script>

<!-- 🔹 RESPONSIVE + BOTTOM NAV CSS -->
<style>
body { background:#f8f9fa; }

/* Sidebar */
#sidebar-wrapper {
    min-height: 100vh;
    width: 250px;
    background: #fff;
}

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

/* 🔥 MOBILE VIEW */
@media (max-width: 768px) {
    #sidebar-wrapper {
        display: none !important;
    }
}

/* 🔥 DESKTOP VIEW */
@media (min-width: 769px) {
    .mobile-bottom-nav {
        display: none;
    }
}

</style>
</head>

<body>

<div class="d-flex">

<!-- ===== SIDEBAR (DESKTOP ONLY) ===== -->
<div id="sidebar-wrapper" class="border-right">
    <div class="text-center p-3">
        <img src="<?= $userprofile ?>" class="rounded-circle" width="90">
        <h6 class="mt-2"><?= $username ?></h6>
        <small><?= $useremail ?></small>
    </div>

    <div class="list-group list-group-flush">
        <a href="index.php" class="list-group-item">Dashboard</a>
        <a href="add_expense.php" class="list-group-item active">Add Expense</a>
        <a href="manage_expense.php" class="list-group-item">Manage</a>
        <a href="profile.php" class="list-group-item">Profile</a>
        <a href="logout.php" class="list-group-item text-danger">Logout</a>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div id="page-content-wrapper" class="w-100 p-3">
    <h4 class="text-center mb-3">Add Expense</h4>

    <form action="" method="POST">
                            <div class="form-group row">
                                <label for="expenseamount" class="col-sm-6 col-form-label"><b>Enter Amount($)</b></label>
                                <div class="col-md-6">
                                    <input type="number" class="form-control col-sm-12" value="<?php echo $expenseamount; ?>" id="expenseamount" name="expenseamount" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="expensedate" class="col-sm-6 col-form-label"><b>Date</b></label>
                                <div class="col-md-6">
                                    <input type="date" class="form-control col-sm-12" value="<?php echo $expensedate; ?>" name="expensedate" id="expensedate" required>
                                </div>
                            </div>
                            <fieldset class="form-group">
                                <div class="row">
                                    <legend class="col-form-label col-sm-6 pt-0"><b>Category</b></legend>
                                    <div class="col-md">

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory4" value="Medicine" <?php echo ($expensecategory == 'Medicine') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory4">
                                                Medicine
                                            </label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory3" value="Food" <?php echo ($expensecategory == 'Food') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory3">
                                                Food
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory2" value="Bills & Recharges" <?php echo ($expensecategory == 'Bills & Recharges') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory2">
                                                Bills and Recharges
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory1" value="Entertainment" <?php echo ($expensecategory == 'Entertainment') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory1">
                                                Entertainment
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory7" value="Clothings" <?php echo ($expensecategory == 'Clothings') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory7">
                                                Clothings
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory6" value="Rent" <?php echo ($expensecategory == 'Rent') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory6">
                                                Rent
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory8" value="Household Items" <?php echo ($expensecategory == 'Household Items') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory8">
                                                Household Items
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="expensecategory" id="expensecategory5" value="Others" <?php echo ($expensecategory == 'Others') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="expensecategory5">
                                                Others
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <div class="form-group row">
                                <div class="col-md-12 text-right">
                                    <?php if ($update == true) : ?>
                                        <button class="btn btn-lg btn-block btn-warning" style="border-radius: 0%;" type="submit" name="update">Update</button>
                                    <?php elseif ($del == true) : ?>
                                        <button class="btn btn-lg btn-block btn-danger" style="border-radius: 0%;" type="submit" name="delete">Delete</button>
                                    <?php else : ?>
                                        <button type="submit" name="add" class="btn btn-lg btn-block btn-success" style="border-radius: 0%;">Add Expense</button>
                                    <?php endif ?>
                                </div>
                            </div>
                        </form>
</div>
</div>

<!-- ===== MOBILE BOTTOM NAV ===== -->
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



<script src="js/jquery.slim.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>feather.replace();</script>

</body>
</html>
