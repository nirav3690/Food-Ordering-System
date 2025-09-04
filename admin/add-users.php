<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add User</h1>

        <br><br>

        <?php 
            if(isset($_SESSION['add'])) 
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }
        ?>

        <form action="" method="POST">

            <table class="tbl-30">
                <tr>
                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" placeholder="User name">
                    </td>
                </tr>
                <tr>
                    <td>Password: </td>
                    <td>
                        <input type="password" name="password" placeholder="User Password">
                    </td>
                </tr>
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="customer_name" placeholder="Full Name">
                    </td>
                </tr>
                <tr>
                    <td>Email: </td>
                    <td>
                        <input type="text" name="customer_email" placeholder="User email">
                    </td>
                </tr>
                <tr>
                    <td>Contact: </td>
                    <td>
                        <input type="text" name="customer_contact" placeholder="User contact">
                    </td>
                </tr>
                <tr>
                    <td>Address: </td>
                    <td>
                        <input type="text" name="customer_address" placeholder="User address">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add User" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>


    </div>
</div>

<?php include('partials/footer.php'); ?>


<?php 
    if(isset($_POST['submit']))
    {
        $hash = ($_POST['password']);
        $password= password_hash($hash, 
        PASSWORD_DEFAULT); 
        $full_name = $_POST['customer_name'];
        $username = $_POST['username'];
        $customer_email= $_POST['customer_email'];
        $customer_contact= $_POST['customer_contact'];
        $customer_address= $_POST['customer_address'];
        $sql = "INSERT INTO `users` ( `username`, 
        `password`,`customer_name`,`customer_email`,`customer_contact`,`customer_address`,`created_at`) VALUES ('$username', 
        '$password','$full_name','$customer_email','$customer_contact','$customer_address', current_timestamp())";
        $res = mysqli_query($conn, $sql);

        if($res==TRUE)
        {
            $_SESSION['add'] = "<div class='success'>User Added Successfully.</div>";
            header("location:".SITEURL.'admin/manage-users.php');
        }
        else
        {
            $_SESSION['add'] = "<div class='error'>Failed to Add User.</div>";
            header("location:".SITEURL.'admin/add-users.php');
        }

    }
    
?>