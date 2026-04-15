<?php
include 'connection.php';
session_start();
$rez = mysqli_query($conn,"SELECT Matični_redni_broj, Ime, Prezime, Odjeljenje from učenici; ");
$ucenici = Array();
$ucenici1 = Array();
$ucenici2 = Array();
$ucenici3 = Array();
$br = 0;
while($row = mysqli_fetch_assoc($rez))
{
$ucenici[$br] = $row['Matični_redni_broj'];
$ucenici1[$br] = $row['Ime'];
$ucenici2[$br] = $row['Prezime'];
$ucenici3[$br] = $row['Odjeljenje'];
$br++;
}
if(isset($_POST['print']))
{
    $uc = $_POST['print'];
    $_SESSION['ucenik']=$uc;
    header("Location:print.php");
}
if(isset($_POST['ukloni']))
{
$temp = $_POST['ukloni'];
$razred = mysqli_fetch_assoc(mysqli_query($conn, "SELECT Odjeljenje from učenici where Matični_redni_broj='$temp';"));
$rez1 = mysqli_query($conn, "DELETE from $učenici where Matični_redni_broj='$temp';");
$rez2 = mysqli_query($conn, "DELETE from $razred[Odjeljenje] where Matični_redni_broj='$temp';");
}
else if(isset($_POST['dodaj']))
{

header("Location:unos.php");
}
else if(isset($_POST['back']))
{
  header("Location:admin.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
    <title>Učenici</title>
</head>
<body>
<form action='' method='POST'>
<button type='submit' name='back' class='back'>&larr;</button>
<table>
    <thead>
      <tr>
        <th>Redni broj u matičnoj knjizi</th>
        <th>Ime</th>
        <th>Prezime</th>
        <th>Odjeljenje</th>
        <th></th>
        <th></th>
      </tr>
</thead>
<tbody>
     <?php 
    for($i=0; $i<$br; $i++)
    {
      echo "<tr><td>$ucenici[$i]</td><td >$ucenici1[$i]</td><td>$ucenici2[$i]</td><td>$ucenici3[$i]</td><td><button  name='ukloni' value='$ucenici[$i]'>Ukloni</button></td><td ><button type = 'submit' name ='print' value='$ucenici[$i]'>Printanje</button></td></tr>";
    }
    ?>
</tbody>
    </table>
    <button type='submit' name='dodaj' class='unosucenika'>Unesite učenika</button>
</form>
</body>
</html>