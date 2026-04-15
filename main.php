<?php

include 'connection.php';
session_start();
$token = $_SESSION['razred'];
include_once 'insert.php';
include_once $token.'.php';


if(!isset($token))
{
  header("Location:login.php");
}
$SQL = "SELECT r.Matični_redni_broj, r.Redni_broj, u.ime, u.prezime from $token r join učenici u on r.Matični_redni_broj=u.Matični_redni_broj order by r.Redni_broj;";
$result = mysqli_query($conn,$SQL);
$ucenici = Array();
$ucenici1 = Array();
$ucenici2 = Array();
$ucenici3 = Array();
$br=0;
while($row=mysqli_fetch_assoc($result))
{
  $ucenici[$br] = $row['Redni_broj'];
  $ucenici1[$br] = $row['ime'];
  $ucenici2[$br]=$row['prezime'];
  $ucenici3[$br]=$row['Matični_redni_broj'];
  $br++;
}
  if(isset($_POST['ukloni']))
  {
  $temp = $_POST['ukloni'];
  $rez1 = mysqli_query($conn, "DELETE from $token where Matični_redni_broj='$temp';");
  $rez2 = mysqli_query($conn, "UPDATE učenici SET Odjeljenje='nema' where Matični_redni_broj='$temp';");
  }
else if(isset($_POST['unos']))
{
$temp = $_POST['unos'];

$_SESSION['učenik'] = $temp;

header("Location:unos".$token.".php");
}
else if(isset($_POST['dodaj']))
{
  header("Location:unos.php");
}
else if(isset($_POST['back']))
{
  session_destroy();
  header("Location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main panel</title>
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
    
</head>
<body>

 <img src="pozadine/logo.png" alt=""></img>
 
  <form action='' method='POST'>
  <h1>Prikaz učenika razreda <?php echo $token?></h1>
  <button type='submit' name='back' class='back'>&larr;</button>
  <table>
    <thead>
      <tr>
        <th>Redni broj</th>
        <th>Ime</th>
        <th>Prezime</th>
        <th></th>
        <th></th>
      </tr>
</thead>
<tbody>
     <?php 
    for($i=0; $i<$br; $i++)
    {
      echo "<tr><td>$ucenici[$i]</td><td >$ucenici1[$i]</td><td>$ucenici2[$i]</td><td><button  name='ukloni' value='$ucenici3[$i]'>Ukloni</button></td><td ><button type = 'submit' name ='unos' value='$ucenici3[$i]'>Unos ocjena</button></td></tr>";
    }
    ?>
</tbody>
    </table>
    <button type='submit' name='dodaj' class='unosucenika'>Unesite učenika</button>
  </form>
</body>
</html>