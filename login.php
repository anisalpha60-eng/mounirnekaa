<?php
session_start();

$serveur = "localhost";
$utilisateur = "root";
$motDePasse = "";
$baseDeDonnees = "Base_Client";

$connexion = new mysqli($serveur, $utilisateur, $motDePasse, $baseDeDonnees);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

$Mail_Clt = $_POST['Mail_Clt'];
$Mot_Clt  = $_POST['Mot_Clt'];

$sql = "SELECT * FROM Client WHERE Mail_Clt = '$Mail_Clt' AND Mot_Clt = '$Mot_Clt'";
$resultat = $connexion->query($sql);

if ($resultat->num_rows > 0) {
    $client = $resultat->fetch_assoc();
    
    $_SESSION['Id_Clt']  = $client['Id_Clt'];
    $_SESSION['No_Clt']  = $client['No_Clt'];
    $_SESSION['Pno_Clt'] = $client['Pno_Clt'];
    
    echo "<h1 style='color:green; text-align:center;'>Bienvenue " . $client['Pno_Clt'] . " " . $client['No_Clt'] . " !</h1>";
    echo "<p style='text-align:center;'><a href='commande_produit.html'>Passer une commande</a></p>";
} else {
    echo "<h1 style='color:red; text-align:center;'>Email ou mot de passe incorrect !</h1>";
    echo "<p style='text-align:center;'><a href='login.html'>Reessayer</a></p>";
}

$connexion->close();
?>