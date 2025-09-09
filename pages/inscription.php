<?php

session_start();
include('../php/connexion.php');

if(isset($_SESSION['connected'])){
    echo '<script>
            window.location.href = "../index.php";
            alert("Vous devez vous déconnecter pour s\'inscrire !");
         </script>';
    exit;
}

if(isset($_POST['inscription'])){


    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    $verif = $conn->prepare("SELECT count(*) FROM clientvip WHERE email = ?");

    $verif->bind_param('s',$email);
    $verif->execute();
    $verif->store_result();
    $verif->bind_result($num_rows);
    $verif->fetch();
        
            if ($num_rows > 0) {
                //clientVip existe
                echo '<script>alert("Cet e-mail déjà associé à un compte");</script>';

            }else {
                
                $req = $conn->prepare("INSERT INTO clientvip (nom,prenom,email,mdp)
                                    VALUES (?,?,?,?);");
                $req->bind_param('ssss',$nom,$prenom,$email,md5($mdp));
                if($req->execute()){
                    echo '<script>
                    window.location.href = "./seconnecter.php";
                    alert("Inscription réussie !");
                        </script>';
                }else {
                    echo '<script>
                    window.location.href = "./inscription.php";
                    alert("Inscription échouée !");
                        </script>';
                }
                $req->close();
            }

    $verif->close();

}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Inscription</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">
</head>
<body>
    
    <section id="header">

        <a href="../index.php" id="gauche"><img src="../img/logo.png " alt="logo"></a>

        <div id="milieu">
            <ul id="navbar">
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="./produits.php">Produits</a></li>
                <li><a href="./assistance.php">Assistance</a></li>
                <li><a href="./retour.php">Retour</a></li>
            </ul>
        </div>

        <div id="droite">
            <a href="./seconnecter.php"><img src="../img/se-connecter.png" class="active-png" alt="connexion-img"></a>
            <a href="../pages/panier.php"><img src="../img/panier.png" alt="panier-img"></a>
        </div>
        
        
    </section>

    <section class="tel-register">
        <section class="register-form">
            <h3>S'inscrire</h3>
            <form action="inscription.php" method="POST">
                <label for="lastname">Nom <span class="etoile">*</span></label>
                <input type="text" id="lastname" name="nom" required>

                <label for="firstname">Prénom <span class="etoile">*</span></label>
                <input type="text" id="firstname" name="prenom" required>

                <label for="email">Email <span class="etoile">*</span></label>
                <input type="email" id="email" name="email" required>

                <label for="password">Mot de passe <span class="etoile">*</span></label>
                <input type="password" id="password" name="mdp" required>

                <label for="confirm-password">Confirmer le mot de passe <span class="etoile">*</span></label>
                <input type="password" id="confirm-password" name="mdpConf" required>

                <button type="submit" name="inscription" class="btn">S'inscrire</button>
            </form>
            <p>Vous avez déjà un compte ? <a href="./seconnecter.php">Se connecter</a></p>
        </section>
    </section>


    <footer>
        <section class="footer-content">
            <div class="col">
                <img class="logo" src="../img/logo-1.png" alt="Logo">
            </div>
                    
            <div class="col">
                <h4>Contact</h4>
                <p><strong>Téléphone :</strong> 05 12 34 56 78</p>
                <p><strong>e-mail :</strong> contact.protx@gmail.com</p>
            </div>

            <div class="col">
                <div class="follow">
                    <h4>Follow Us</h4>
                    <div class="icons">
                        <a href="https://web.facebook.com/profile.php?id=61575936148462"><img src="../img/facebook.png" alt="Facebook icon"></a>
                        <a href="https://www.instagram.com/protx_officiel/"><img src="../img/instagram.png" alt="instagram icon"></a>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="copyright">
            <p>2025 © ProtX - Tous droits réservés</p>
        </div>
    </footer>
    <script src="../scripts/scripts.js"></script>
</body>
</html>