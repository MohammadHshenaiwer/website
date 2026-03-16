<?php
include "connect.php";

?>



?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF -8">
        <meta name="viewport"   content="width=device-width, initial-scal=1">
        <meta name="log in " content="log in page for the admin.">
        <title>LoL</title>
        <link rel="shortcut icon" href="./image/weblogo.png" type="imgae/x-icon">

        <link rel="stylesheet" href="style/reset.css"> 
        <link rel="stylesheet" href="style/login.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
      <body>
        <img id="background" src="image/back.png">
        <header> <h1> LOL.GG</h1> </header>
        <main>
            <div class="login">
              <form action="" method="POST">
                <h2 class="title">Log in</h2>
                <input class="inputs" type="text" id="username" name="username" placeholder="USERNAME">
                <br>
                <input class="inputs" type="password" id="password" name="password" placeholder="PASSWORD">
                <div class="sign">
                  
                    <button type="submit" name="login" class="fa-solid fa-arrow-right fa-beat"></button>
                    <?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * from admin where username='$username' and password='$password';";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
      $_SESSION['privilleged'] = $username;
      header("location:home.php");
  } else {
    echo "<p id='error-message'>Invalid username or password</p>";
  }
}
?>
                  
                </div>
              </form>
            </div>
          </main>
    </body>
</html>