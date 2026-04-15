<?php
include 'connection.php';
$SQL = "SELECT * FROM korisnici";
$rez = mysqli_query($conn,$SQL);
$niz = Array();
$niz1 = Array();
$niz2 = Array();
$br=0;
while($row = mysqli_fetch_assoc($rez))
{
$niz[$br] = $row['Token'];
$niz1[$br] = $row['User_korisnika'];
$niz2[$br] = $row['Pass_korisnik'];
$br++;
}
if(isset($_POST['ukloni']))
{
    $temp = $_POST['ukloni'];
    $rez = mysqli_query($conn,"DELETE from korisnici where Token='$temp'");
}
if(isset($_POST['unos']))
{
  header("Location:unoskorisnika.php");
}
if(isset($_POST['back']))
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
    <title>Korisnici</title>
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
</head>
<body>
  <form action='' method='POST'>
  <button type='submit' name='back' class='back'>&larr;</button>
<table>
    <thead>
      <tr>
        <th>Odjeljenje</th>
        <th>User</th>
        <th>Password</th>
        <th> </th>
      </tr>
</thead>
<tbody>
     <?php 
    for($i=0; $i<$br; $i++)
    {
      echo "<tr><td>$niz[$i]</td><td >$niz1[$i]</td><td>$niz2[$i]</td><td><button  name='ukloni' value='$niz[$i]'>Ukloni</button></td>";
    }
    ?>
</tbody>
    </table>
    <button type = 'submit' name ='unos'>Unos korisnika</button>
  </form>
    
</body>
</html>