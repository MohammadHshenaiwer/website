<?php
include "connect.php";

$rank = $_GET["rank"];
$id = $_GET["id"];

$sql = "SELECT * FROM tier WHERE rank=$rank;";
$result = mysqli_query($con, $sql);

$row = mysqli_fetch_assoc($result);
$rank = $row["rank"];
$champname = $row["Champname"];
$Winrate = $row["Winrate"];
$counter = $row["counter"];
$Matches = $row["Matches"];
$Tier = $row["Tier"];



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newrank = $_POST["newrank"];
    $Champname = $_POST["Champname"];
    $Winrate = $_POST["Winrate"];
    $counter = $_POST["counter"];
    $Matches = $_POST["Matches"];
    $Tier = $_POST["Tier"];

    $sql = "UPDATE tier SET rank='$newrank', Champname='$Champname', Winrate='$Winrate', counter='$counter', Matches='$Matches', Tier='$Tier' WHERE id=$id;";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "data updated successfully";
        $sql = "UPDATE tier SET rank = rank + 1 WHERE rank-1 != $newrank and rank >= $newrank and id != $id;";

        $result = mysqli_query($con, $sql);

        if ($result) {
            echo "Ranks updated successfully";
        } else {
            die(mysqli_error($con));
        }

        $sql = "UPDATE tier SET rank = rank - 1 WHERE rank-1 != $newrank and rank < $newrank and id != $id;";

        $result = mysqli_query($con, $sql);

        if ($result) {
            echo "Ranks updated successfully";
        } else {
            die(mysqli_error($con));
        }



        header("Location: tier.php");
    } else {
        die(mysqli_error($con));
    }

}
?>
<!DOCTYPE html>
<html>

<head lang="en">
    <meta charset="UTF -8">
    <meta name="viewport" content="width=device-width, initial-scal=1">
    <meta name="update champion  " content="allowing the user to update chosen champion.">
    <title>Tier List</title>
    <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">

    <link rel="stylesheet" href="style/reset.css">
    <link rel="stylesheet" href="style/addchamp.css">
</head>

<body>

    <h1>Update champion</h1>
    <form method="post">
        <div class="contaner">
            <label>rank name</label>
            <input type="text" name="newrank" value=<?php echo $rank ?>>


            <label>Champion name</label>
            <input type="text" name="Champname" value=<?php echo $champname ?>>

            <label>Win rate</label>
            <input type="text" name="Winrate" value=<?php echo $Winrate . '%' ?>>

            <label>Champion counter</label>
            <input type="text" name="counter" value=<?php echo $counter ?>>

            <label>Champion matches</label>
            <input type="text" name="Matches" value=<?php echo $Matches ?>>

            <label>Champion tier</label>
            <input type="text" name="Tier" value=<?php echo $Tier ?>>

            <button type="submit"> Update champion</button>
        </div>
    </form>
</body>

</html>