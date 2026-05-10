<?php
//base de données "cinecards"
$pdo = new PDO('mysql:host=localhost;dbname=cinecards', 'root', 'root'); // base de données avec les infos de l'utilisateur
// récupération des données pour créer le compte
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom_utilisateur']);
    $email = trim($_POST['mail']);

    // hache le mot de passe 
    $password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT); 

    //insert l'utilisateur dans la table "user" de la base de données "cinecards"
    $stmt = $pdo->prepare('INSERT INTO user (`name`, `email`, `password`) VALUES (?, ?, ?)');
    $stmt->execute([$nom, $email, $password]);

    header('Location: logincinecards.php'); // renvoyer vers la page de connection
exit();
}
// envoyer des données 
?>
<form method="POST"> 
    <input type="text" name="nom_utilisateur" placeholder="Nom" required>
    <input type="email" name="mail" placeholder="Email" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">Créer mon compte</button>
</form>