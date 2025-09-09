<?php

session_start();
include('../php/connexion.php');

if(isset($_GET['idProduit'])){
    $idProduit = $_GET['idProduit'];
    $req = $conn->prepare("SELECT * FROM produit WHERE idProduit=?");
    $req->bind_param("i",$idProduit);
    $req-> execute();

    $produit = $req->get_result();
    
}else {
    header('location: ../index.php');
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Produit</title>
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


    <section class="produit-details">
        <?php while($row = $produit->fetch_assoc()){ ?>
                <div class="produit-image">
                    <img src=".<?php echo $row['image'] ?>" alt="<?php echo $row['nomProduit'] ?>">
                </div>
                    
                <div class="details">
                    <p><strong>Catégorie :</strong> <?php echo $row['categorie'] ?></p>
                    <h4><?php echo $row['nomProduit'] ?></h4>
                    <p><strong>Format :</strong> <?php echo $row['format'] ?></p>
                    <p><strong>Prix :</strong> <?php echo $row['prixUnitaire'] ?> DA</p>
                    
                    <div class="quantite-selector">
                        <form method="POST" action="panier.php">
                            <input type="number" name="quantite" value="1" min="1">
                            
                            <input type="hidden" name="idProduit" value="<?php echo $row['idProduit'] ?>">
                            <input type="hidden" name="image" value="<?php echo $row['image'] ?>"/>
                            <input type="hidden" name="nom" value="<?php echo $row['nomProduit'] ?>"/>
                            <input type="hidden" name="prix" value="<?php echo $row['prixUnitaire'] ?>"/>
                            <button id="ajouter-panier" type="submit" name="ajoutPanier">Ajouter au panier</button>
                        </form>
                    </div>
                    
                    <p><strong>Description : </strong><?php echo $row['description'] ?></p>
                    <p><strong>Composition :</strong> <?php echo $row['composition'] ?></p>
                </div>
        <?php } ?>
    </section>



    <section class="similaires">
        <h4>Produits similaires</h4>
        <div class="similaires-container">
            <?php include('../php/produit_similaire.php'); ?>
            <?php while($row = $prod->fetch_assoc()) { ?>
                <div class="produit">
                    <img src=".<?php echo $row['image']; ?>" alt="<?php echo $row['nomProduit']; ?>">
                    <div class="produit-desc">
                        <p><strong><?php echo $row['nomProduit'] ?></strong></p>
                        <p><?php echo $row['format'] ?></p>
                        <p><?php echo $row['prixUnitaire'] ?> DA</p>
                    </div>
                    <a href="page-produit.php?idProduit=<?php echo $row['idProduit'] ?>">Aperçu</a>
                </div>
            <?php } ?>
        </div>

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