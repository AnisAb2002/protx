<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Assistance</title>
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
                <li><a href="./assistance.php" class="active">Assistance</a></li>
                <li><a href="./retour.php">Retour</a></li>
            </ul>
        </div>

        <div id="droite">
            <a href="seconnecter.php"><img src="../img/se-connecter.png" alt="connexion-img"></a>
            <?php if(isset($_SESSION['connected'])){ ?>
                <a href="seconnecter.php"><?php echo $_SESSION['prenom'] ?></a>
            <?php }?>
            <a href="../pages/panier.php"><img src="../img/panier.png" alt="panier-img"></a>
        </div>
        
        
    </section>

    <section class="tel-assistance">
        <section class="assistance-formulaire">
            <h3>Demande d'assistance</h3>
            <?php if(!isset($_SESSION['connected'])) { ?>
                <p>Profitez des conseils personnalisés de nos experts en nutrition sportive 
                    grâce à notre service d’assistance, exclusivement réservé à nos clients VIP.
                    Connectez-vous à votre compte pour y accéder !</p>
                <form action="seconnecter.php">
                    <button type="submit" name="se_connecter" class="btn">Se connecter</button>
                </form>
                <p>Vous n'avez pas de compte ? <a href="./inscription.php">Créer un compte</a></p>

            <?php } else{ ?>
                <p>Remplissez ce formulaire pour que nous puissions vous recommander le produit le mieux adapté à vos besoins.</p>
                
                <form action="../php/demande_assistance.php" method="POST">

                    <label for="taille">Taille (cm) <span class="etoile">*</span></label>
                    <input type="number" id="taille" name="taille" required>
                
                    <label for="poids">Poids (kg) <span class="etoile">*</span></label>
                    <input type="number" id="poids" name="poids" required>
                
                    <label for="objectif">Quel est votre objectif ? <span class="etoile">*</span></label>
                    <select id="objectif" name="objectif" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="perte-de-poids">Perte de poids</option>
                        <option value="prise-de-masse">Prise de masse</option>
                        <option value="maintien-de-forme">Maintien de la forme</option>
                        <option value="amélioration-performance">Amélioration des performances</option>
                    </select>
                
                    <button type="submit" name="valider_demande_ass" >Envoyer</button>
                </form>

            <?php } ?>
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