<?php

session_start();
if(isset($_POST['ajoutPanier'])){ //ma yella n'ajouter ar le panier s le bouton ajouter au panier

    if(isset($_SESSION['panier'])){ //panier déja remplis on ajoute

        $produit_vect_id = array_column($_SESSION['panier'],"idProduit"); //récupere les id igellan di panier

        if(!in_array($_POST['idProduit'], $produit_vect_id)){
            
            $idProduit = $_POST['idProduit'];

            $produit_vect = array(
                'idProduit'=>$_POST['idProduit'],
                'nomProduit'=>$_POST['nom'],
                'quantite'=>$_POST['quantite'],
                'image'=>$_POST['image'],
                'prix'=>$_POST['prix']
            );
        
            $_SESSION['panier'][$idProduit] = $produit_vect;
        }else{
            echo '<script>alert("Produit déjà ajouté");</script>';
        }

    }else { //panier vide 
        $idProduit = $_POST['idProduit'];
        $nomProduit = $_POST['nom'];
        $qnt = $_POST['quantite'];
        $image = $_POST['image'];
        $prix = $_POST['prix'];

        $produit_vect = array(
            'idProduit'=>$idProduit,
            'nomProduit'=>$nomProduit,
            'quantite'=>$qnt,
            'image'=>$image,
            'prix'=>$prix
        );
        
        $_SESSION['panier'][$idProduit] = $produit_vect;
    }

    calculTotalPanier();

}else if(isset($_POST['supp'])){
    $idProduit = $_POST['idProduit'];
    unset($_SESSION['panier'][$idProduit]);
     
    calculTotalPanier();
}

function calculTotalPanier(){
    $total = 0;

    foreach($_SESSION['panier'] as $key => $value){
        $produits = $_SESSION['panier'][$key];

        $prix = $produits['prix'];
        $quantite = $produits['quantite'];

        $total = $total + ($prix * $quantite);  
    }
    $_SESSION['total'] = $total;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Panier</title>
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
            <a href="seconnecter.php"><img src="../img/se-connecter.png" alt="connexion-img"></a>
            <?php if(isset($_SESSION['connected'])){ ?>
                <a href="seconnecter.php"><?php echo $_SESSION['prenom'] ?></a>
            <?php }?>
            <a href="panier.php"><img src="../img/panier.png" alt="panier-img" class="active-png"></a>
        </div>
    </section>


    <section id="hero">
        <h1>Panier</h1>
    </section>
    
    <section id="panier">
        <table>
            <thead>
                <tr>
                    <td>Supprimer</td>
                    <td>Photo</td>
                    <td>Produit</td>
                    <td>Prix</td>
                    <td>Quantité</td>
                    <td>Sous-Total</td>
                </tr>
            </thead>
            <?php if(isset($_SESSION['panier'])){
                foreach($_SESSION['panier'] as $key => $value) { ?>
                    
                <tbody>
                    <tr>
                        <td>
                            <form method="POST" action="panier.php">
                                <input type="hidden" name="idProduit" value="<?php echo $value['idProduit']; ?>" />
                                <input type="submit" name="supp" value="X" class="supp-icon" />
                            </form>
                        </td>

                        <td><img src=".<?php echo $value['image']; ?>" alt="photo produit"></td>
                        <td><?php echo $value['nomProduit']; ?></td>
                        <td><?php echo $value['prix']; ?> DA</td>
                        <td class="panier-quantite"> <?php echo $value['quantite']; ?> </td>
                        <td><?php echo $value['quantite'] * $value['prix'];?> DA</td>
                    </tr>
                </tbody>

            <?php } } ?>
  
        </table>
    </section>

    <section id="passer-commande">

        <h4>Valider la commande</h4>

        <div id="commande">
            <p><strong>Total :</strong> <?php echo $_SESSION['total']; ?> DA</p>

            <form method="POST" action="commander.php">
                <input type="submit" name="commander" value="Commander" id="commander" />
            </form>
            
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
    <script src="../scripts/script.js"></script>
</body>
</html>