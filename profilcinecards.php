<?php
session_start(); // ouvrir une session 

// page sécurisée profil. utilisateur pas connecté = rediriger vers la page de connection
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: logincinecards.php');
    exit;
}
// connexion avec la base de données "cinecards"
$pdo = new PDO('mysql:host=localhost;dbname=cinecards', 'root', 'root');

// quand j'appuie sur le bouton "enregistrer"
if (isset($_POST['modifier'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    //préparation de l'update 
    $stmt = $pdo->prepare('UPDATE user SET name = ?, email = ? WHERE id = ?');
    $stmt->execute([$nom, $email, $_SESSION['utilisateur_id']]);
    //update la session
    $_SESSION['nom'] = $nom;
    $_SESSION['email'] = $email;
}

// quand j'appuie sur le bouton "supprimer"
if (isset($_POST['supprimer'])) {
    $stmt = $pdo->prepare('DELETE FROM user WHERE id = ?');
    $stmt->execute([$_SESSION['utilisateur_id']]);
    //supprime et redirige vers la page de création de compte
    session_destroy();
    header('Location: inscription.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
</head>
<body>
    <!-- affichage des infos de l'utilisateur connecté -->
<h1>Bienvenue, <?= htmlspecialchars($_SESSION['nom']); ?> !</h1> 
<p>Email : <?= htmlspecialchars($_SESSION['email']); ?></p>

<h2>Modifier mon compte</h2>
<form method="POST"> <!-- informations de l'utilisateur à modifier -->
    <input type="text" name="nom" value="<?= htmlspecialchars($_SESSION['nom']); ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['email']); ?>" required>
    <button type="submit" name="modifier">Enregistrer</button> <!-- bouton qui envoie les nouvelles données -->
</form>

<h2>Supprimer mon compte</h2>
<form method="POST">
    <button type="submit" name="supprimer">Supprimer mon compte</button>
</form>

<!-- lien vers le site ou la page de deconnection -->
<a href="cinecards.php">Cinécards</a>
<a href="logoutcinecards.php">Se déconnecter</a>

</body>
</html>