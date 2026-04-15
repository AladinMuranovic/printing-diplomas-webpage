
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="admin.css?v=<?php echo time(); ?>">
    <script>
    function otvori(k)
    {
     window.open(k+".php", "_self");
    }
    </script>
    <title>Admin panel</title>
</head>
<body>

<button type='submit' name='back' class='back' value="login" onclick="otvori(this.value)">&larr;</button>
<img src="pozadine/logo.png" alt=""></img>
 
    <div class='container'>
    <button onclick="otvori(this.value)" value="ucenici" class='admin'><i class="fa-solid fa-user-group"></i>Učenici</button>
    <button onclick="otvori(this.value)" value="korisnici" class='admin'><i class="fa-solid fa-user"></i>Korisnici</button>
    <button onclick="otvori(this.value)" value="odjeljenja" class='admin'><i class="fa-solid fa-users"></i>Odjeljenja</button>
</div>

</body>
</html>