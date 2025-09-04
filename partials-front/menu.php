<?php include('config/constants.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodhub</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="http://localhost/food-order-main/" title="Logo">
                    <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>
<br>
            <div class="menu text-right">
                <ul>
                    <li>
                        <!-- <a href="<?php echo SITEURL; ?>food-order-main/">Home</a> -->
                    </li>
                    <li class="nav-item"><a href="categories.php" class="nav-link active">Categories</a> </li>
                    <!-- <li>
                        <a href="<?php echo SITEURL; ?>categories">Categories</a>
                    </li> -->
                    <li class="nav-item"><a href="foods.php" class="nav-link active">Foods</a> </li>
                    <!-- <li>
                        <a href="foods.php">Foods</a>
                    </li> -->
                    <li>            
							<?php
						if(empty($_SESSION["u_id"]))
							{
								echo '<li class="nav-item"><a href="login.php" class="nav-link active">User Login</a> </li>';
                                echo '<li class="nav-item"><a href="admin/login.php" class="nav-link active">Admin Login</a> </li>';
							}
						else
							{
                                    echo  '<li class="nav-item"><a href="myorders.php" class="nav-link active">Myorders</a> </li>';
									echo  '<li class="nav-item"><a href="logout.php" class="nav-link active">Logout</a> </li>';
							}
						?>
                    </li>
                </ul>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>