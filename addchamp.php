<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id  =  $_POST["id"];
    $rank =$_POST["rank"];
    $Champname  =  $_POST["Champname"];
    $Winrate  =  $_POST["Winrate"];
    $counter  =  $_POST["counter"];
    $Matches  =  $_POST["Matches"];
    $Tier  =  $_POST["Tier"];

    $sql = "INSERT INTO tier (rank,Champname,Winrate,counter,Matches,Tier) VALUES ('$rank', '$Champname','$Winrate' , '$counter' ,  '$Matches', '$Tier');";
    $result = mysqli_query($con, $sql);

    if($result) {
        echo "data inserted successfully";


        $updateRanksSql = "UPDATE tier SET rank = rank + 1 WHERE rank > $rank;";
        $updateRanksResult = mysqli_query($con, $updateRanksSql);

        if ($updateRanksResult) {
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
    <meta name="add champion " content="allowing the user to add champion to the tier list .">
    <title>Add new champion</title>
    <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">

    <link rel="stylesheet" href="style/reset.css"> 
   <link rel="stylesheet" href="style/addchamp.css">
</head>

<body>
    
    <h1>Add new champion</h1>
    <form method="post">
        <div class="contaner">

        <label>Champion rank</label>
        <input type="text" name="rank">
            
    
        <label>Champion name</label>
        <input type="text" name="Champname">

  
        <label>Win rate</label>
        <input type="text" name="Winrate">
   

        <label>Champion counter</label>
        <input type="text" name="counter">
    
  
        <label>Champion matches</label>
        <input type="text" name="Matches">
   
        <label>Champion tier</label>
        <input type="text" name="Tier">
    
    <button type="submit"> Add champion</button>
</div>
</form>
</body>
</html>