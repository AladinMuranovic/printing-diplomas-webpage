<?php
include 'connection.php';
if(isset($_POST['unesi']))
{
    $token = $_POST['token'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $rez = mysqli_query($conn, "INSERT INTO korisnici VALUES ('$token','$user','$pass');");
    header("Location:korisnici.php");
}
if(isset($_POST['back']))
{
    header("Location:korisnici.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unos korisnika</title>
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
</head>

<body>
<form action='' method="POST">
<button type='submit' name='back' class='back'>&larr;</button>
    
    <table>
        <tbody>
            <td>Odjeljenje</td><td><input name='token'></td>
            <td>Username</td><td><input name='username'></td>
            <td>Password</td><td><input name='password'></td>
</tbody>
</table>
<button name='unesi'>Unesite korisnika</button>
</form>
</body>
</html>