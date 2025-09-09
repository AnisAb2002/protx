<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Produits</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">
</head>
<body>
    
    <section id="header">

        <a href="../index.php" id="gauche"><img src="../img/logo.png " alt="logo"></a>

        <div id="milieu">
            <ul id="navbar">
                <li><a href="../index.php">Accueil</a></li>
                <li><a href="./produits.php" class="active">Produits</a></li>
                <li><a href="./assistance.php">Assistance</a></li>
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


    <section id="hero">
        <h1>Nos Produits</h1>
        <p>Nos produits sont sélectionnés auprès de la société <strong>GoldenBody</strong>.</p>
    </section>
    
    <?php include('../php/produit_cat.php');
    foreach ($listeProduits as $nomCat => $produits) { ?>

        <section class="categorie">
            <h4><?php echo $nomCat ?></h4>
            <div class="categorie-container">
                <?php while($row = $produits->fetch_assoc()) { ?>
                <div class="produit">
                    <img src=".<?php echo $row['image'] ?>" alt="<?php echo $row['nomProduit'] ?>">
                    <div class="produit-desc">
                    <p><strong><?php echo $row['nomProduit'] ?></strong></p>
                        <p><?php echo $row['format'] ?></p>
                        <p><?php echo $row['prixUnitaire'] ?> DA</p>
                    </div>
                    <a href="./page-produit.php?idProduit=<?php echo $row['idProduit'] ?>">Aperçu</a>
                </div>
                <?php } ?>
            </div>
        </section>
        
    <?php } ?>


 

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
    <script src="../scripts/script.js"></script>
</body>
</html>