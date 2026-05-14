<?php
session_start();

if (!isset($_SESSION['Id_Clt'])) {
    echo "<h1 style='color:red; text-align:center;'>Vous devez vous connecter d'abord !</h1>";
    echo "<p style='text-align:center;'><a href='login.html'>Se connecter</a></p>";
    exit();
}

$serveur = "localhost";
$utilisateur = "root";
$motDePasse = "";
$baseDeDonnees = "Base_Client";

$connexion = new mysqli($serveur, $utilisateur, $motDePasse, $baseDeDonnees);

if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

$Id_client    = $_SESSION['Id_Clt'];
$Vendeur_prod = $_POST['Vendeur_prod'];
$Prix_prod    = $_POST['Prix_prod'];
$Ref_prod     = $_POST['Ref_prod'];
$Colr_prod    = $_POST['Colr_prod'];
$Qant_prod    = $_POST['Qant_prod'];

$sql = "INSERT INTO Commande_produit (Id_client, Vendeur_prod, Prix_prod, Ref_prod, Colr_prod, Qant_prod) 
        VALUES ($Id_client, '$Vendeur_prod', '$Prix_prod', '$Ref_prod', '$Colr_prod', $Qant_prod)";

if ($connexion->query($sql) === TRUE) {
    echo "<h1 style='color:green; text-align:center;'>Commande enregistree !</h1>";
    echo "<p style='text-align:center;'>Merci " . $_SESSION['Pno_Clt'] . "</p>";
} else {
    echo "<h1 style='color:red; text-align:center;'>Erreur : " . $connexion->error . "</h1>";
}

$connexion->close();
?>