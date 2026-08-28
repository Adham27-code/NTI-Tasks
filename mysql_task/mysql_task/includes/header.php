<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html>
<head>
<title>My MySQL Site</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
  <span class="site-name">MyDataSite</span>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="page1_high_salary.php">High Salary</a>
    <a href="page2_customer_by_id.php">Search by ID</a>
    <a href="page3_orders_count.php">Orders Count</a>
    <a href="page4_best_sellers.php">Best Sellers</a>
    <a href="page5_employees_managers.php">Employees</a>
    <a href="page6_search_customer_name.php">Search by Name</a>
    <a href="page7_customers_by_city.php">By City</a>
    <a href="page8_products_qty_threshold.php">By Quantity</a>
    <a href="page9_top3_richest_city.php">Top 3 Rich</a>
    <a href="page10_product_sales_details.php">Product Details</a>
    <?php if (isset($_SESSION['customer_id'])) { ?>
      <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['customer_name']); ?>)</a>
    <?php } else { ?>
      <a href="login.php">Login</a>
    <?php } ?>
  </div>
</div>

<div class="header">
  <h1>Welcome to MySQL</h1>
</div>
