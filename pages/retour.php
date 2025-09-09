<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Retour</title>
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
                <li><a href="./assistance.php" >Assistance</a></li>
                <li><a href="./retour.php" class="active">Retour</a></li>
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
            <h3>Demande de retour produit</h3>
            <?php if(!isset($_SESSION['connected'])) { ?>
                <p>Vous avez acheté un produit et constaté une anomalie ? Vous n’êtes pas satisfait ? <br>
                    Pas d’inquiétude ! En tant que client VIP, vous pouvez effectuer une demande de 
                    retour dans un délai d’une semaine suivant la date d’achat. Un agent prendra en
                    charge votre requête dans les plus brefs délais. Connectez-vous pour lancer votre demande.
                </p>
                <form action="seconnecter.php">
                    <button type="submit" name="se_connecter" class="btn">Se connecter</button>
                </form>
                <p>Vous n'avez pas de compte ? <a href="./inscription.php">Créer un compte</a></p>

            <?php } else{ ?>
                <p>Remplissez ce formulaire pour que nous puissions répondre à votre demande.</p>
            
                <form action="../php/demande_retour.php" method="POST">

                    <label for="date_achat">Date d'achat <span class="etoile">*</span></label>
                    <input type="date" id="date_achat" name="date_achat" required>

                    <label for="anomalie">Type d’anomalie constatée <span class="etoile">*</span></label>
                    <select id="anomalie" name="anomalie" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="peremption">Produit périmé</option>
                        <option value="produit-endommage">Produit endommagé</option>
                        <option value="erreur-de-produit">Erreur de produit livré</option>
                        <option value="insatisfaction-generale">Insatisfaction générale</option>
                        <option value="autre">Autre</option>
                    </select>

                    <label for="details">Détails supplémentaires <span class="etoile">*</span></label>
                    <textarea id="details" name="details" rows="6" placeholder="Décrivez précisément le problème rencontré..." required></textarea>

            
                    <button type="submit" name="valider_demande_retour" >Envoyer</button>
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