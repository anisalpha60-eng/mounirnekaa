<?php
// ============================================
// inscription.php - حفظ بيانات التسجيل
// ============================================

// 1️⃣ الاتصال بقاعدة البيانات
$serveur = "localhost";
$utilisateur = "root";
$motDePasse = "";
$baseDeDonnees = "base_client";  // تأكد من الاسم الصحيح!

$connexion = new mysqli($serveur, $utilisateur, $motDePasse, $baseDeDonnees);

// التحقق من الاتصال
if ($connexion->connect_error) {
    die("<h1 style='color:red; text-align:center;'>❌ Erreur de connexion: " . $connexion->connect_error . "</h1>");
}

// 2️⃣ التحقق من وصول البيانات
echo "<pre>";
print_r($_POST);  // لعرض البيانات المرسلة (للتجربة فقط)
echo "</pre>";

// 3️⃣ استرجاع البيانات مع التحقق
$No_Clt   = isset($_POST['No_Clt']) ? $_POST['No_Clt'] : '';
$Pno_Clt  = isset($_POST['Pno_Clt']) ? $_POST['Pno_Clt'] : '';
$Age_Clt  = isset($_POST['Age_Clt']) ? $_POST['Age_Clt'] : 0;
$Wi_Clt   = isset($_POST['Wi_Clt']) ? $_POST['Wi_Clt'] : 0;
$Tel_Clt  = isset($_POST['Tel_Clt']) ? $_POST['Tel_Clt'] : '';
$Mail_Clt = isset($_POST['Mail_Clt']) ? $_POST['Mail_Clt'] : '';
$Adr_Clt  = isset($_POST['Adr_Clt']) ? $_POST['Adr_Clt'] : '';
$Mot_Clt  = isset($_POST['Mot_Clt']) ? $_POST['Mot_Clt'] : '';
$Sexe_Clt = isset($_POST['Sexe_Clt']) ? $_POST['Sexe_Clt'] : '';

// 4️⃣ التحقق من عدم وجود قيم فارغة
if (empty($No_Clt) || empty($Pno_Clt) || empty($Mail_Clt) || empty($Mot_Clt)) {
    die("<h1 style='color:red; text-align:center;'>❌ Tous les champs sont obligatoires!</h1>");
}

// 5️⃣ إنشاء استعلام الإدخال
$sql = "INSERT INTO Client (No_Clt, Pno_Clt, Age_Clt, Wi_Clt, Tel_Clt, Mail_Clt, Adr_Clt, Mot_Clt, Sexe_Clt) 
        VALUES ('$No_Clt', '$Pno_Clt', $Age_Clt, $Wi_Clt, '$Tel_Clt', '$Mail_Clt', '$Adr_Clt', '$Mot_Clt', '$Sexe_Clt')";

// 6️⃣ تنفيذ الاستعلام
if ($connexion->query($sql) === TRUE) {
    echo "<h1 style='color:green; text-align:center;'>✅ Inscription reussie!</h1>";
    echo "<p style='text-align:center;'><a href='login.html'>Aller a la connexion</a></p>";
} else {
    echo "<h1 style='color:red; text-align:center;'>❌ Erreur SQL: " . $connexion->error . "</h1>";
    echo "<p style='text-align:center;'>Requete: " . $sql . "</p>";
}

$connexion->close();
?>