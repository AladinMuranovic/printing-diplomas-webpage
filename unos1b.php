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
<tr><td>Latinski jezik</td><td><input name='unos[]'  value=".$row['Latinski_jezik']."></input></tr>
<tr><td>Matematika</td><td><input name='unos[]'  value=".$row['Matematika']."></input></tr>
<tr><td>Informatika</td><td><input name='unos[]'  value=".$row['Informatika']."></input></tr>
<tr><td>Fizika</td><td><input name='unos[]' value=".$row['Fizika']." ></input></tr>
<tr><td>Hemija - Kemija</td><td><input name='unos[]'value=".$row['Hemija_Kemija']."></input></tr>
<tr><td>Biologija</td><td><input name='unos[]'  value=".$row['Biologija']."></input></tr>
<tr><td>Historija - Povijest</td><td><input name='unos[]' value=".$row['Historija_Povijest']." ></input></tr>
<tr><td>Geografija</td><td><input name='unos[]' value=".$row['Geografija']." ></input></tr>
<tr><td>Muzička kultura - Glazbena kultura</td><td><input name='unos[]' value=".$row['Muzička_kultura']." ></input></tr>
<tr><td>Likovna kultura - Glazbena kultura</td><td><input name='unos[]' value=".$row['Likovna_kultura']." ></input></tr>
<tr><td>Tjelesni i zdravstveni odgoj</td><td><input name='unos[]' value=".$row['Tjelesni_odgoj']." ></input></tr>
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
for($i=0; $i<14; $i++)
{
    $unosi[$i]=$_POST['unos'][$i];
    echo $unosi[$i];
}

 $SQL = "UPDATE $token SET Maternji_jezik=$unosi[0], Strani_jezik1=$unosi[1], Strani_jezik2=$unosi[2], Latinski_jezik=$unosi[3], Matematika=$unosi[4], Informatika=$unosi[5],Fizika=$unosi[6], Hemija_Kemija=$unosi[7], Biologija=$unosi[8], Historija_Povijest=$unosi[9], Geografija=$unosi[10], Muzička_kultura=$unosi[11], Likovna_kultura=$unosi[12], Tjelesni_odgoj=$unosi[13] WHERE Matični_redni_broj='$temp';";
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