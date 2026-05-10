<?php
 session_start(); 

 //tentative de connection à la base de données, sinon = message d'erreur
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=cinecards', 'root','root');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit('Erreur de connexion à la base de données : ' . $e->getMessage());
    
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

//vérifie que les champs email et mot de passe ont été rempli, sinon = message d'erreur
if (empty($email) || empty($password)) {
echo "Veuillez remplir tous les champs.";
return;
}

//vérifie si le format de l'email est valide, sinon = message d'erreur
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
echo "Adresse email invalide.";
return; 
}

//cherche dans la base de données si l'email saisi correspond
$stmt = $pdo->prepare('SELECT * FROM user WHERE email =:email');
$stmt->execute (['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

//cherche dans la base de données si l'utilisateur et le mot de passe correspond
if ($user && password_verify($password, $user['password'])){ 
   $_SESSION['utilisateur_id'] = $user ['id'];
    $_SESSION['nom'] = $user ['name'];
     $_SESSION['email'] = $user ['email'];

     header('location:profilcinecards.php'); // renvoyer vers la page de profil
     exit;
     //si ça ne correspond pas = message d'erreur
} else {
    echo "Email ou mot de passe incorrect.";
}
} 


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinécards</title>
</head>
<body> <!-- connexion et envoie des données-->
    <form action="logincinecards.php" method="POST">
        <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>

</form>

</body>
</html>