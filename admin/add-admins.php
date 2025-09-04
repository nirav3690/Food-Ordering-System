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
                    <td>Admin Id: </td>
                    <td>
                        <input type="text" name="id" placeholder="ID">
                    </td>
                </tr>
                <tr>
                    <td>Admin name: </td>
                    <td>
                        <input type="text" name="admin_name" placeholder="Admin Name">
                    </td>
                </tr>
                <tr>
                    <td>Password: </td>
                    <td>
                        <input type="password" name="password" placeholder="Admin Password">
                    </td>
                </tr>
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="full_name" placeholder="Full Name">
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
        $full_name = $_POST['full_name'];
        $username = $_POST['adminname'];
        $id= $_POST['id'];

        $sql = "INSERT INTO `tbl_admin` ( `id`, 
        `full_name`,`username`,`password`) VALUES ('$id','$full_name','$username', 
        '$password')";
 
        $res = mysqli_query($conn, $sql);

        if($res==TRUE)
        {
            $_SESSION['add'] = "<div class='success'>Admin Added Successfully.</div>";
            header("location:".SITEURL.'admin/manage-admins.php');
        }
        else
        {
            $_SESSION['add'] = "<div class='error'>Failed to Add User.</div>";
            header("location:".SITEURL.'admin/add-admins.php');
        }

    }
    
?>