<?php
include 'connection.php';
session_start();
$token = $_SESSION['razred'];
if($token=="A")
{
    $content = "
    
    <table>
    <tbody class='container'>
    <tr><td>Prezime</td><td><input type='text' name='unos[]'><td></tr>
    <tr><td>Ime</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Roditelji(onako kako pise u svjedočanstvu)</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Spol</td><td><input type='text' name='unos[]'><td><tr>
    </tbody>
    <tbody class='container'>
    <tr><td>Datum rođenja</td><td><input type='text' name='unos[]'></td><td><input type='text' name='unos[]'><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Rođen u</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Općina</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Država</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Državljanin</td><td><input type='text' name='unos[]'></td></tr>
    </tbody>
    <tbody class='container'>
    <tr><td>Odjeljenje</td><td><input type='text' name='razred'></td></tr>
    <tr><td>Smjer</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Maternji jezik</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Strani jezik (I)</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Strani jezik (II)</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Fakultativni predmet</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Redni broj u matičnoj knjizi</td><td><input type='text' name='unos[]'></td></tr>
    </tbody>
    </table>
    
    ";
}
else
{
    $content = "
    
    <table>
    <tbody class='container'>
    <tr><td>Prezime</td><td><input type='text' name='unos[]'><td></tr>
    <tr><td>Ime</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Roditelji(onako kako pise u svjedočanstvu)</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Spol</td><td><input type='text' name='unos[]'><td><tr>
    </tbody>
    <tbody class='container'>
    <tr><td>Datum rođenja</td><td><input type='text' name='unos[]'></td><td><input type='text' name='unos[]'><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Rođen u</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Općina</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Država</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Državljanin</td><td><input type='text' name='unos[]'></td></tr>
    </tbody>
    <tbody class='container'>
    <tr><td>Odjeljenje</td><td><select name='razred'>
    <option value='$token'>$token</option></select></td></tr>
    <tr><td>Smjer</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Maternji jezik</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Strani jezik (I)</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Strani jezik (II)</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Fakultativni predmet</td><td><input type='text' name='unos[]'></td></tr>
    <tr><td>Redni broj u matičnoj knjizi</td><td><input type='text' name='unos[]'></td></tr>
    </tbody>
    </table>
    </div>";
    
}
if(isset($_POST['kraj']))
{
    $unosi = Array();
    for($i=0; $i<17; $i++)
    {
        $unosi[$i]=$_POST['unos'][$i];

    }
    $raz = $_POST['razred'];
    $SQL = "INSERT into učenici values ('$unosi[16]', '$unosi[1]', '$unosi[0]', '$unosi[2]', '$unosi[3]', '$raz', '$unosi[11]', '$unosi[12]', '$unosi[13]', '$unosi[14]', '$unosi[4]', '$unosi[5]', '$unosi[6]', '$unosi[7]', '$unosi[8]', '$unosi[9]', '$unosi[10]', '$unosi[15]'); ";
    $rez = mysqli_query($conn,$SQL);
    if($token !="A")
    {
        header("Location:main.php");
        session_abort();
    }
    else
    {
        header("Location:ucenici.php");
        session_abort();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unos učenika</title>
    <link rel="stylesheet" href="unos.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Rajdhani&display=swap" rel="stylesheet">

</head>
<body>
    <form action='' method='POST'>
    <?php
    echo $content
    ?>
    <button type='submit' name='kraj'>Završi unos</button>
</form>
</body>
</html>