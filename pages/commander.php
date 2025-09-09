<?php
session_start();

if(!empty($_SESSION['panier']) && isset($_POST['commander'])){




}else{
    header('location: ../index.php');
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Commande</title>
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
            <a href="./seconnecter.php"><img src="../img/se-connecter.png" alt="connexion-img"></a>
            <?php if(isset($_SESSION['connected'])){ ?>
                <a href="seconnecter.php"><?php echo $_SESSION['prenom'] ?></a>
            <?php }?>
            <a href="panier.php"><img src="../img/panier.png" alt="panier-img"></a>
        </div>
        
        
    </section>

    <section class="tel-register">
        <section class="register-form">
            <h3>Passer une commande</h3>
            <form action="../php/passer_commande.php" method="POST" id="commande-form">
                <label for="nom">Nom <span class="etoile">*</span></label>
                <input type="text" id="lastname" name="nom" required>

                <label for="prenom">Prénom <span class="etoile">*</span></label>
                <input type="text" id="firstname" name="prenom" required>

                <label for="telephone">Téléphone <span class="etoile">*</span></label>
                <input type="tel" id="email" name="tel" required>

                <label for="adresse">Adresse <span class="etoile">*</span></label>
                <input type="text" id="adresse" name="adresse" required>

                <p>Total : <?php echo $_SESSION['total']; ?> DA</p>
                <button type="submit" name="valider_commande" class="btn">Commander</button>
            </form>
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