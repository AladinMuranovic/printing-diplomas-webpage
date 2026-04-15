<?php 
include 'connection.php';
session_start();
$temp = $_SESSION['učenik'];
$token = $_SESSION['razred'];
$rez3 = mysqli_query($conn, "SELECT * from $token where Matični_redni_broj=$temp;");
while($row = mysqli_fetch_assoc($rez3))
{
$content = "
<table>
<thead>
<tr>
  <th>Predmet</th>
  <th>Ocjena</th>
</tr>
</thead>
<tbody>
<tr><td>Maternji jezik</td><td><input name='unos[]' value=".$row['Maternji_jezik']."></input></tr>
<tr><td>Strani jezik 1</td><td><input name='unos[]' value=".$row['Strani_jezik1']." ></input></tr>
<tr><td>Strani jezik 2</td><td><input name='unos[]'  value=".$row['Strani_jezik2']."></input></tr>
<tr><td>Matematika</td><td><input name='unos[]'  value=".$row['Matematika']."></input></tr>
<tr><td>OOM</td><td><input name='unos[]'  value=".$row['OOM']."></input></tr>
<tr><td>IsiBP</td><td><input name='unos[]'  value=".$row['IsiBP']."></input></tr>
<tr><td>Računarske mreže</td><td><input name='unos[]' value=".$row['Računarske_mreže']." ></input></tr>
<tr><td>Web dizajn</td><td><input name='unos[]'value=".$row['Web_dizajn']."></input></tr>
<tr><td>Web tehnologije</td><td><input name='unos[]'  value=".$row['Web_tehnologije']."></input></tr>
<tr><td>Filozofija</td><td><input name='unos[]' value=".$row['Filozofija']." ></input></tr>
<tr><td>Tjelesni i zdravstveni odgoj</td><td><input name='unos[]' value=".$row['Tjelesni_odgoj']." ></input></tr>
<tr><td>Fakultativni</td><td><input name='unos[]' value=".$row['Fakultativni']." ></input></tr>
</tbody>
</table>
<button type='submit' name='kraj' value='dodaj'>Dovrši unos</button>
";
}
if(isset($_POST['nazad']))
{
    session_abort();
    header("Location:main.php");
    
}
if(isset($_POST['kraj']))
{
$unosi = Array();
for($i=0; $i<12; $i++)
{
    $unosi[$i]=$_POST['unos'][$i];
    echo $unosi[$i];
}

 $SQL = "UPDATE $token SET Maternji_jezik=$unosi[0], Strani_jezik1=$unosi[1], Strani_jezik2=$unosi[2], Matematika=$unosi[3], OOM=$unosi[4], IsiBP=$unosi[5], Računarske_mreže=$unosi[6], Web_dizajn=$unosi[7], Web_tehnologije=$unosi[8], Filozofija=$unosi[9], Tjelesni_odgoj=$unosi[10], Fakultativni=$unosi[11] WHERE Matični_redni_broj='$temp';";
 $rez = mysqli_query($conn,$SQL);
 session_abort();
header("Location:main.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unos ocjena</title>
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
</head>
<body>
<form action = '' method='POST'>
<button type="submit" name="nazad" class="back">&larr;</button>
    <?php
    echo $content;
    ?>
</form>
</body>
</html>