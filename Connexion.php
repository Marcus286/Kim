<?php
$conn = new mysqli("localhost","root","","stage");
if($conn->connect_error){
    die("Erreur de connecxion a la BDD : " . $conn->connect_error);
}else{
    echo "Connexion reussie a la DBB";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>
    <form action="" method="post">
        <label for="">Numero</label>
        <input type="text">
        <label for="">Mot de passe</label>
        <input type="text">
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>