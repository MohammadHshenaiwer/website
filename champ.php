<?php
include "connect.php";

    $id  =  $_GET["id"];

    $sql="SELECT * FROM champions WHERE id=$id;";
    $result = mysqli_query($con, $sql);
    $row =mysqli_fetch_assoc($result);
    $champback = $row["champback"];
    $champpic = $row["champpic"];
    $champname = $row["champname"];
    $champstory = $row["champstory"];
    $champlink =$row["champlink"];


    $hp = $row["hp"];
    $mana = $row["mana"];
    
    $armor = $row["armor"];
    $magicres = $row["magicres"];
    
    $damage = $row["damage"];
     $critdamage = $row["critdamage"];
     
     $movespeed = $row["movespeed"];
     $attackspeed = $row["attackspeed"];



     $counter1name = $row["counter1name"];
     $matches1 = $row["matches1"];
     $winrate1 = $row["winrate1"];

     $counter2name = $row["counter2name"];
     $matches2 = $row["matches2"];
     $winrate2 = $row["winrate2"];

     $counter3name = $row["counter3name"];
     $matches3 = $row["matches3"];
     $winrate3 = $row["winrate3"]  ;

    
    
    ?>




<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF -8">
    <meta name="viewport"   content="width=device-width, initial-scal=1">
    <meta name="champ" content="this page will provide information about the specific champion  .">
    <title>LoL</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">

    <link rel="stylesheet" href="style/reset.css"> 
    <link rel="stylesheet" href="style/staylechamp.css">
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
          <li> <a href="champions.php">CHAMPS</a></li>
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
   
    <main>
        <img class="background" src=<?php echo $champback;  ?>>
        
        <div class="champ-info">
        <img src=<?php echo $champpic; ?> width="150"> 
        <h1 class="name"><?php echo $champname; ?></h1>
        <a class="lore" href=<?php echo $champlink; ?>><?php echo $champstory; ?></a>        
        </div> 
        <div class="changetables">
        <button type="button" class="Buttonstatus" onclick="openstatus()">status</button>
        <button type="button" class="Buttonscounter" onclick="opencounter()">counter</button>
       </div>
        <div class="tables">
       <DIV class="status">
            <table >
                <tr>
                    <td colspan="2"><span class="word"> BASE STATUS</span></td>
                </tr>
                <tr>
                    <td><span class="word">Health</span> <br> <hr> <span class="number"><?php echo $hp; ?></span></td>
                    <td><span class="word">Mana </span> <br> <hr> <span class="number"><?php echo $mana; ?></span></td>
                </tr>
                <tr>
                    <td><span class="word">Armor</span> <br> <hr> <span class="number"><?php echo $armor; ?></span></td> 
                    <td><span class="word">Magic res</span> <br> <hr> <span class="number"><?php echo $magicres; ?></span></td>
                </tr>
                <tr>
                    <td><span class="word">Damage</span> <br> <hr> <span class="number"><?php echo $damage; ?></span></td>
                    <td><span class="word">crit.damage</span> <br> <hr> <span class="number"><?php echo $critdamage .'%'; ?></span></td>
                </tr>
                <tr></tr>
                    <td><span class="word">move speed</span> <br> <hr> <span class="number"><?php echo $movespeed; ?></span></td>
                    <td><span class="word">Attack speed</span> <br> <hr> <span class="number"><?php echo $attackspeed; ?></span></td>

            </table>

        </div>
        <div class="counter">
            <table>
                <tr class="colums">
                    <td>Counter</td>
                    <td>Matches</td>
                    <td>Win rate</td>
                </tr>
                <tr>
                    <td> <?php echo $counter1name; ?></td>
                    <td><?php echo $matches1; ?></td>
                    <td><?php echo $winrate1 .'%' ; ?></td>
                </tr>
                <tr>
                    <td><?php echo $counter2name; ?></td>
                    <td><?php echo $matches2; ?></td>
                    <td><?php echo $winrate2.'%'; ?></td>
                </tr>
                <tr>
                    <td><?php echo $counter3name; ?></td>
                    <td><?php echo $matches3; ?></td>
                    <td><?php echo $winrate3.'%'; ?></td>
                </tr>
            </table>

        </div>
        

    </div>
    </main>

    <hr id="line">
  <footer id="footerContaner">
    <div class="footer">
      <p class="end">owner mohammad shenaiwer inspierd by U.gg</p>
    </div>
  </footer>

</body>
</html>
<script src="script.js"></script>
<script>
 
        let counter =document.querySelector('.counter');
        let status =document.querySelector('.status')

       function opencounter(){
        status.style.display = 'none';
        counter.style.display = 'inline-block';

        }
        function openstatus(){
        status.style.display = 'inline-block';
        counter.style.display = 'none';
        }


    
</script>