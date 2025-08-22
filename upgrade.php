<?php
$pageName = 'upgrade';
include "connect.php";

$user_id = $_SESSION['user_id'];

// Fetch the old plan details for the current user
$select_user = "SELECT * FROM `user` WHERE `user_id`=$user_id";
$run_user = mysqli_query($connect, $select_user);
$fetch_user = mysqli_fetch_assoc($run_user);
$oldplan_id = $fetch_user['plan_id'];

$select_old_plan = "SELECT * FROM `plan` WHERE `plan_id`=$oldplan_id";
$run_old_plan = mysqli_query($connect, $select_old_plan);
$fetch_old_plan = mysqli_fetch_assoc($run_old_plan);

$oldprice = $fetch_old_plan['price'];

// Fetch upgradeable plans (greater than current)
$select1 = "SELECT * FROM `plan` WHERE `plan_id` > $oldplan_id";
$run1 = mysqli_query($connect, $select1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>plaNest - Upgrade Plan</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/test.css">
  <style>
    body {
      font-family: "Roboto", sans-serif;
      background: #f9fafb;
      margin: 0;
      padding: 0;
    }
   .title {
    text-align: center;
    padding: 30px 20px;
    background-color: #1d71ac; /* blue background */
    color: #fff; /* white text */
    border-radius: 8px; /* optional: rounded corners */
    margin: 20px auto; /* space around the title */
    max-width: 90%;
  }
    .title h1 {
      font-size: 2rem;
      color: #f9fafb;
      margin: 0;
    }
    .slide {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      padding: 20px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .card h4 {
      font-size: 1.3rem;
      margin-bottom: 10px;
      color: #444;
    }
    .card .member {
      color: #555;
      font-weight: 500;
      margin-bottom: 10px;
    }
    .card p {
      font-size: 0.95rem;
      color: #666;
      margin: 10px 0;
    }
    .price {
      font-size: 1.2rem;
      font-weight: bold;
      color: #2c7be5;
      margin: 15px 0;
    }
    .card a {
      display: inline-block;
      padding: 10px 20px;
      background: #2c7be5;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      transition: background 0.3s ease;
    }
    .card a:hover {
      background: #1a5db0;
    }
  </style>
</head>
<body>
  <?php include('theside.php'); ?>

  <div class="title">
    <!-- <?php if ($oldplan_id == 4) { ?>
      <h1>No Plans To Upgrade</h1>
    <?php } else { ?> -->
      <h1>Discover Our Plans</h1>
    <!-- <?php } ?> -->
  </div>

  <?php if ($oldplan_id != 4) { ?>
  <div class="slide">
    <?php while ($key = mysqli_fetch_assoc($run1)) { ?>
      <div class="card">
        <h4><?php echo $key['plan_name']; ?></h4>
        <p class="member"><?php echo $key['members']; ?> <i class="fa-solid fa-users"></i></p>
        <p><?php echo $key['description']; ?></p>
        <p class="price"><?php echo $key['price'] - $oldprice; ?> $</p>
        <a href="pay.php?plan=<?php echo $key['plan_id']; ?>">Choose Plan</a>
      </div>
    <?php } ?>
  </div>
  <?php } ?>
  
  <script src="test.js"></script>
  <script src="js/thside.js"></script>
</body>
</html>
