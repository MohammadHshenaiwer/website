<?php
include "connect.php";
session_start();

?>




<!DOCTYPE html><!--to tell the browser that you are using html version 5-->
<html>
<head>
     <meta charset="UTF -8">
    <meta name="viewport" content="width=device-width, initial-scal=1">
    <meta name="champions" content="provide all the champions to the user.">
    <title>LoL</title>
    <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">   

    <link rel="stylesheet" href="style/reset.css"> <!--to reset the style that is provided from the browseres-->
   <link rel="stylesheet" href="style/staylechamps.css">
   <link rel="stylesheet" href="style/stayle.css">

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
          <li> <a id="page-on" href="champions.php">CHAMPS</a></li>
          <li> <a  href="tier.php">TIER LIST</a></li>
          <li> <?php
    if (isset($_SESSION['privilleged'])) {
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


    
<img class="background" src="https://d1ki6hjeuoplax.cloudfront.net/images/_1200x630_crop_center-center_82_none_ns/LOL-ranked.jpg?mtime=1659973335" >


    <main>
        <div id="title-page"><h1>CHAMPIONS</h1></div>
        <div class="champions">
            <?php
              $sql = "SELECT * FROM champions;";
              $result = mysqli_query($con, $sql);
              if ($result) {
                  while ($row = mysqli_fetch_array($result)) {
                      $id = $row["id"];
                      $champname = $row["champname"];
                      $champpic = $row["championspic"];
              
                      echo "<div class='box'><a href='champ.php?id=$id'><img id='champpic' src='$champpic' style='width: 180px;'></a></div>";

                  }
              }
              ?>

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