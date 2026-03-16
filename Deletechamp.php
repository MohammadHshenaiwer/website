<?php
include "connect.php";

// deleteUser.php?id=$id
if (isset($_GET["rank"])) {
    $rank = $_GET["rank"];
    $id = $_GET["id"];

    $sql = "delete from tier where id=$id";
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo ('your user has been deleted');
        header('Location: tier.php');

    } else {
        die(mysqli_error($con));
    }

}
?>