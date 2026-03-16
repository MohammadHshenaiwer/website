<?php
include "connect.php";
session_start();

?>



<!DOCTYPE html><!--to tell the browser that you are using html version 5-->
<html>

<head>
  <meta charset="UTF -8">
  <meta name="viewport" content="width=device-width, initial-scal=1">
  <meta name="homepage " content="a welcome page for the user."> 
  <title>LoL</title>
  <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <link rel="stylesheet" href="style/reset.css"> <!--to reset the style that is provided from the browseres-->
  <link rel="stylesheet" href="style/stayleh.css">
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
          <li> <a id="page-on" href="home.php">HOME</a></li>
          <li> <a href="champions.php">CHAMPS</a></li>
          <li> <a href="tier.php">TIER LIST</a></li>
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

        <div class="toggle-slider">
    <button id="toggleSliderButton" style="font-size:24px" onclick="toggleSlider()">Toggle Slider</button>
  </div>


        

  <video muted loop id="myVideo" autoplay>
    <source src="Untitled video - Made with Clipchamp (1).mp4" type="video/mp4">
  </video>
  <video muted loop id="myVideo1" autoplay>
    <source src="Untitled video - Made with Clipchamp (1).mp4" type="video/mp4">
  </video>


  <main>
    <div id="myCarousel" class="carousel slide" data-ride="carousel">

      <ol class="carousel-indicators">
        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#myCarousel" data-slide-to="1"></li>
        <li data-target="#myCarousel" data-slide-to="2"></li>
        <li data-target="#myCarousel" data-slide-to="3"></li>
        <li data-target="#myCarousel" data-slide-to="4"></li>
        <li data-target="#myCarousel" data-slide-to="5"></li>
        <li data-target="#myCarousel" data-slide-to="6"></li>
        <li data-target="#myCarousel" data-slide-to="7"></li>
        <li data-target="#myCarousel" data-slide-to="8"></li>
        <li data-target="#myCarousel" data-slide-to="9"></li>

      </ol>

      <!-- Wrapper for slides -->
      <div class="carousel-inner">
        <div class="item active">
            <?php
            $id=1;
           echo "<a href='champ.php?id=$id'><img src='./image/Pantheon_0.png' style='width:100%;'></a>";
          ?>
        </div>

        <div class="item">
            <?php
            $id=2;
           echo "<a href='champ.php?id=$id'><img src='https://ddragon.leagueoflegends.com/cdn/img/champion/splash/Aatrox_0.jpg' style='width:100%;'></a>";
          ?>
        </div>

        <div class="item">
            <?php
            $id=3;
           echo "<a href='champ.php?id=$id'><img src='./image/Sett_0.png' style='width:100%;'></a>";
          ?>
        </div>

        <div class="item">
            <?php
            $id=4;
           echo "<a href='champ.php?id=$id'><img src='./image/Diana_0.png' style='width:100%;'></a>";
          ?>
        </div>
        <div class="item">
            <?php
            $id=5;
           echo "<a href='champ.php?id=$id'><img src='./image/Zed_0.png' style='width:100%;'></a>";
          ?>
        </div>
        <div class="item">
            <?php
            $id=6;
           echo "<a href='champ.php?id=$id'><img src='./image/Warwick_0.png' style='width:100%;'></a>";
          ?>
        </div>
        <div class="item">
            <?php
            $id=7;
           echo "<a href='champ.php?id=$id'><img src='./image/Caitlyn_0.png' style='width:100%;'></a>";
          ?>
        </div>
        <div class="item">
            <?php
            $id=8;
           echo "<a href='champ.php?id=$id'><img src='./image/Draven_0.png' style='width:100%;'></a>";
          ?>
        </div>

        <div class="item">
            <?php
            $id=9;
           echo "<a href='champ.php?id=$id'><img src='https://ddragon.leagueoflegends.com/cdn/img/champion/splash/Yasuo_0.jpg' style='width:100%;'></a>";
          ?>
        </div>

        <div class="item">
            <?php
            $id=10;
           echo "<a href='champ.php?id=$id'><img src='https://ddragon.leagueoflegends.com/cdn/img/champion/splash/Yone_0.jpg' style='width:100%;'></a>";
          ?>
        </div>
      </div>

      <!-- Left and right controls -->
      <a class="left carousel-control" href="#myCarousel" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="right carousel-control" href="#myCarousel" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>

    <div class="about">
      <h1>About</h1>
      <div class="boxes">

        <div class="leaugeoflegands">
          <h4>leauge of legands</h4>

          <p>"League of Legends" is a team-based game where players control powerful characters with unique abilities,
            battling against another team to destroy their base. It's all about strategy, quick thinking, and skillful
            play to outmaneuver opponents and win.</p>
        </div>


        <div class="lol">
          <h4>LOL.GG</h4>
          <P>Welcome to our site, dedicated to League of Legends champions. Discover insights into their unique
            strengths and gameplay here</P>
        </div>


        <div class="me">
          <h4>about me</h4>
          <p>hello my name is mohammad hani shenaiwer a cyber security student at HTU hoping to get Ds in this semester
          </p>
        </div>

      </div>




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