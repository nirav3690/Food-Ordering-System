<?php 

    include('../config/constants.php');

    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id=$id";

    $res = mysqli_query($conn, $sql);

    if($res==true)
    {
        $_SESSION['delete'] = "<div class='success'>User Deleted Successfully.</div>";
        header('location:'.SITEURL.'admin/manage-users.php');
    }
    else
    {
        $_SESSION['delete'] = "<div class='error'>Failed to Delete User. Try Again Later.</div>";
        header('location:'.SITEURL.'admin/manage-users.php');
    }


?>