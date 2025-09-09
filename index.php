<?php session_start(); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="./img/favicon.png" type="image/x-icon">
</head>
<body>

    <section id="header">

        <a href="./index.php" id="gauche"><img src="./img/logo.png " alt="logo" class="active-png"></a>

        <div id="milieu">
            <ul id="navbar">
                <?php if((isset($_SESSION['connected'])) && ($_SESSION['email']=='admin@admin.com')){ ?>
                        <li><a href="./pages/admin_commandes.php">Commandes</a></li>
                        <li><a href="./pages/admin_retour.php">Retour</a></li>
                <?php } else if((isset($_SESSION['connected'])) && $_SESSION['email']=='assistant@assistant.com'){ ?>
                        <li><a href="./pages/assist.php">Assistance</a></li>
                    <?php } else{ ?>
                        <li><a href="./index.php" class="active">Accueil</a></li>
                        <li><a href="./pages/produits.php">Produits</a></li>
                        <li><a href="./pages/assistance.php">Assistance</a></li>
                        <li><a href="./pages/retour.php">Retour</a></li>
                   <?php } ?>
            </ul>
        </div>

        <div id="droite">
            <a href="./pages/seconnecter.php"><img src="./img/se-connecter.png" alt="connexion-img"></a>
            <?php if(isset($_SESSION['connected'])){ ?>
                <a href="./pages/seconnecter.php"><?php echo $_SESSION['prenom'] ?></a>
            <?php }?>
            <a href="./pages/panier.php"><img src="./img/panier.png" alt="panier-img"></a>
        </div>
        
        
    </section>


    <section id="hero">
        <img src="./img/logo.png" alt="Logo ProtX">
        <h1>Boostez vos performances</h1>
        <p>Découvrez les meilleurs compléments alimentaires pour atteindre vos objectifs sportifs.</p>
        <button  onclick="window.location.href = './pages/produits.php'">Voir les produits</button>
    </section>
    

    <section id="descriptions"  class="section-p1 section-m1">
        <h4>Pourquoi utiliser des compléments alimentaires ?</h4>
        <p>Les compléments alimentaires jouent un rôle essentiel
            dans la performance et la récupération des athlètes.</p>
        <div id="description-countainer">
            <div class="description">
                <img src="./img/muscle.png" alt="muscle">
                <h6>Une prise de masse musculaire plus efficace grâce aux protéines.</h6>
            </div>

            <div class="description">
                <img src="./img/energy.png" alt="muscle">
                <h6>Une augmentation de l’énergie et de l’endurance avec les BCAA et la créatine.</h6>
            </div>

            <div class="description">
                <img src="./img/recuperation.png" alt="muscle">
                <h6>Une meilleure récupération musculaire après l’entraînement.</h6>
            </div>

            <div class="description">
                <img src="./img/nutrition.png" alt="muscle">
                <h6>Un apport nutritionnel optimal même avec un régime strict.</h6>
            </div>
        </div>
    </section>


    <section id="meilleurs-produits">
        <h2>Meilleurs Produits</h2>

        <div class="meilleurs-produits-countainer">

            <?php include('php/meilleur_produits.php');?>
            <?php while($row = $meilleur_prod->fetch_assoc()){ ?>
                <div class="meilleur-prod">
                    <img src="<?php echo $row['image'] ?>" alt="<?php echo $row['nomProduit'] ?>">
                    <div class="meilleur-prod-desc">
                        <p><strong><?php echo $row['nomProduit'] ?></strong></p>
                        <p><?php echo $row['format'] ?></p>
                        <p><?php echo $row['prixUnitaire'] ?> DA</p>
                    </div>
                    <a href="./pages/page-produit.php?idProduit=<?php echo $row['idProduit'] ?>">Aperçu</a>
                </div>
            <?php } ?>

        </div>

        <div>
            <button onclick="window.location.href = './pages/produits.php'">Voir les produits</button>
        </div>
    </section>


    <section id="a-propos" class="section-p1">
        <h2>À propos de ProtX</h2>
        <ul id="a-propos-countainer">
            <li>
                Chez <strong>Protix</strong>, nous croyons que chaque athlète mérite 
                d'atteindre ses objectifs. C’est pourquoi nous proposons 
                des compléments alimentaires de haute qualité, conçus pour 
                optimiser la performance, favoriser la prise de masse, et 
                accélérer la récupération.
            </li>
            <li>
                Notre mission est d'accompagner les sportifs, amateurs 
                comme professionnels, en leur offrant des produits sûrs,
                efficaces et scientifiquement formulés. Nous travaillons
                en collaboration avec des nutritionnistes et des 
                experts du sport pour garantir la qualité et la 
                transparence de chaque produit.
            </li>
            <li>
                Tous nos produits sont soigneusement sélectionnés auprès
                de la société <strong>GoldenBody</strong>, reconnue pour la qualité de ses
                importations. <strong>GoldenBody</strong> travaille exclusivement avec des 
                marques de renommée internationale telles que <strong>TREC</strong> 
                et <strong>USN</strong>, réputées pour leur sérieux, leur efficacité et leur 
                conformité aux normes de santé. Ce partenariat nous 
                permet de garantir à nos clients des compléments alimentaires 
                fiables, authentiques et adaptés aux besoins des athlètes les plus exigeants.
            </li>
            <li>
                Protix, c’est bien plus qu’un site de vente. C’est une 
                communauté de passionnés, une plateforme de conseils, 
                et une source de motivation pour tous ceux qui 
                souhaitent progresser et rester en forme.
            </li>
        </ul>
        <h2>Nos valeurs</h2>
        <ul id="a-propos-countainer">
            <li>
                Qualité garantie.
            </li>
            <li>
                Transparence des ingrédients.
            </li>
            <li>
                Accompagnement et assistance pour clients inscrits.
            </li>
            <li>
                Respect des normes de santé et de sécurité.
            </li>
        </ul>
    </section>


    <footer>
        <section class="footer-content">
            <div class="col">
                <img class="logo" src="./img/logo-1.png" alt="Logo">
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
                        <a href="https://web.facebook.com/profile.php?id=61575936148462"><img src="./img/facebook.png" alt="Facebook icon"></a>
                        <a href="https://www.instagram.com/protx_officiel/"><img src="./img/instagram.png" alt="instagram icon"></a>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="copyright">
            <p>2025 © ProtX - Tous droits réservés</p>
        </section>
    </footer>

    <script src="scripts/script.js"></script>
</body>
</html>