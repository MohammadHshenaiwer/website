<?php
include "connect.php";
session_start();

?>

<!DOCTYPE html>
<html>
<head lang="en">
<meta name="tier" content="provide tier list to the user.">
    <meta charset="UTF -8">
    <meta name="viewport" content="width=device-width, initial-scal=1">
    <title>Tier List</title>
    <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">

    <link rel="stylesheet" href="style/reset.css"> 
   <link rel="stylesheet" href="style/stayletier.css">
   <link rel="stylesheet" href="style/stayle.css">


   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

   <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css"
    integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
<header>
    <nav>
      <ul class="navigationBar">

        <li><a href='#'><img width="45px" src="./image/logo.png"></a></li>
        <input type='checkbox' id='check' />

        <span class="pages">
        <li> <a href="home.php">HOME</a></li>
          <li> <a href="champions.php">CHAMPS</a></li>
          <li> <a id="page-on" href="tier.php">TIER LIST</a></li>
          <li> <?php
    if (isset($_SESSION['privilleged'])) {
        $user = $_SESSION['privilleged'];
        echo "<a href='signout.php'>SIGN OUT</a> ";
    } else {
        echo " <a href='login.php'>LOG IN</a>";
    }
    ?></li>
            <label for="check" class="close-menu"><i class="fas fa-times"></i></label>
          

        </span>

        <label for="check" class="open-menu"><i class="fas fa-bars"></i></label>
      </ul>
    </nav>
  </header>

  <audio autoplay id="theSong" loop>
    <source src="The Call  Season 2022 Cinematic - League of Legends (ft. 2WEI, Louis Leibfried, and Edda Hayes).mp3"
      type="audio/mpeg">
  </audio>

  <div class="song"><button id="songButton" style="font-size:24px" onclick="playSong()"> <i
        class="material-icons">music_note</i></button></div>








    <main>
        <img class="background" src="https://wallpapers.com/images/featured/1920x1080-league-of-legends-background-m54i08fbn7lnv13f.jpg" >
         <div class="tabletier">
            <h1> TIER LIST</h1>
                <table>
                        <thead>
                        <tr class="headingwite">
                            <td>Champ</td>
                            <td>Win rate</td>
                            <td>Counter</td>
                            <td>Matches</td>
                            <td>Tier</td>
                          <?php
             if (isset($_SESSION['privilleged'])) {
           echo "<button ><a href='addchamp.php'>Add Champion</a></button>";
             }
            ?></td>
                        </tr>
                        </thead>

                    <tbody>
                    <?php
              $sql = "SELECT * FROM tier  ORDER BY rank ASC;";
                $result = mysqli_query($con, $sql);

                  if ($result) {
             while ($row = mysqli_fetch_array($result)) {
                  $rank=$row["rank"];
                  $champname = $row["Champname"];
                  $Winrate = $row["Winrate"];
                  $counter = $row["counter"];
                  $Matches  = $row["Matches"];
                  $Tier = $row["Tier"];
                  $id=$row["id"];
                  echo "
                    <tr>
                  <td>$champname</td>
                  <td>$Winrate%</td>
                <td>$counter</td>
                  <td>$Matches</td>
                  <td>$Tier</td>";

        if (isset($_SESSION['privilleged'])) {
            echo "<td>
                      <button><a href='Updatchamp.php?rank=$rank&id=$id'><i class='fas fa-pen-to-square'></i></a></button>
                      <button><a href='Deletechamp.php?rank=$rank&id=$id'><i class='fa-solid fa-trash'></i></a></button>
                  </td>";
        }

        echo "</tr>";
    }
}
?>
                </table>
            </div>

                
    </main>


    <hr id="line">
  <footer id="footerContaner">
    <div class="footer">
      <p class="end">owner mohammad shenaiwer inspierd by U.gg</p>
    </div>
  </footer>
  <script src="script.js"></script>
</body>
</html>