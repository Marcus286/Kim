<?php
$conn = new mysqli("localhost","root","","stage");
if($conn->connect_error){
    die("Erreur de connecxion a la BDD : " . $conn->connect_error);
}else{
    echo "Connexion reussie a la DBB";
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nom = $_POST['nom'];
    $Prenom = $_POST['Prenom'];
    $Numero = $_POST['Numero'];

    $insertion = $conn->prepare("INSERT INTO users (nom,Prenom,Numero)
    VALUES (?,?,?)");
    $insertion->bind_param("sss",$nom,$Prenom,$Numero);
    if($insertion->execute()){
        echo "vous avez creer votre compte";
    }else{
        echo "La creation de votre compte a echoué";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon site </title>
</head>
<body>
    <h1>Login</h1>
    <form action="" method="POST">
        <label for="">Nom</label>
        <input type="" name="nom"><br>
        <label for="">Prenom</label>
        <input type="text" name="Prenom"><br>
        <label for="">Numero</label>
        <input type="text" name="Numero">
        <button type="submit">S'inscrire</button>
    </form>
</body>
</html>