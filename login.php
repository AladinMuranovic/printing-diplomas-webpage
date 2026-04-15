<?php
include 'connection.php';
session_start();

if(isset($_SESSION['razred']))
{
  if($_SESSION['razred']!="A")
  {
  header("Location:main.php");
 
  }
 
}
$warn = " ";
if($_SERVER['REQUEST_METHOD']=="POST")
{

  $user=$_POST['user'];
  $pass=$_POST['pass'];
  $SQL = "SELECT User_korisnika, Pass_korisnik, Token from korisnici where User_korisnika='$user' and Pass_korisnik='$pass';";
  $Rez=mysqli_query($conn,$SQL);
  if(mysqli_num_rows($Rez)==0)
  {
    $warn = "<div class='warning'>Pogresan unos, molimo pokusajte ponovo.</div>";
  }
  else
  {
    $row = mysqli_fetch_assoc($Rez);
    $_SESSION['razred']=$row['Token'];
    if($row['Token']!="A")
    {
    
    header("Location:main.php");
   
    }
    else
    {
    header("Location:admin.php");
  
    }


  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css?v=<?php echo time(); ?>">
    <title>Document</title>
</head>
<body>




<div id="bg"></div>


<form action="login.php" method="POST">
  <div class="form-field">
    <input type="text" placeholder="Unesite vas username" name="user" required />
  </div>
  
  <div class="form-field">
    <input type="password" placeholder="Unesite vasu lozinku" name="pass" required/></div>
  
  <div class="form-field">
    <button class="btn" type="submit">Log in</button>
  </div>

  <?php
  echo $warn;
  ?>

</form>

  


</body>
</html>