<?php

session_start();
include('../php/connexion.php');



if(isset($_POST['se_connecter'])){

    $email = $_POST['email'];
    $mdp = md5($_POST['mdp']);

    $req = $conn->prepare("SELECT idClientVIP,nom,prenom,email,mdp FROM clientvip WHERE email=? and mdp=?");
    $req->bind_param('ss',$email,$mdp);
    
    if($req->execute()){
        
        $req->bind_result($idClientVip,$nom,$prenom,$email,$mdp);
        $req->store_result();

        if($req->num_rows() == 1){
            
            $req->fetch();

            $_SESSION['idClientVip'] = $idClientVip;
            $_SESSION['nom'] = $nom;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['email'] = $email;
            $_SESSION['connected'] = true;

            if($email == 'assistant@assistant.com'){
            header('location: assist.php');
            }else if($email == 'admin@admin.com'){
                header('location: admin_commandes.php');
            }else{
            header('location: ../index.php');
            }

        }else {
            echo '<script>
            window.location.href = "seconnecter.php";
            alert("Compte inexistant");
             </script>';
             
        }

    }else {
        echo '<script>
            window.location.href = "seconnecter.php";
            alert("Erreur");
             </script>';
    }


}


if(isset($_POST['se_deconnecter'])){

    if(isset($_SESSION['connected'])){
        unset($_SESSION['connected']);
        unset($_SESSION['nom']);
        unset($_SESSION['email']);
        header('location: seconnecter.php');
        exit;
    }


}



?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProtX - Connexion</title>
    <link rel="stylesheet" href="../style/style.css">
    <link rel="shortcut icon" href="../img/favicon.png" type="image/x-icon">
</head>
<body>
    
    <section id="header">

        <?php if(!(isset($_SESSION['connected']) && (($_SESSION['email']=='admin@admin.com') || ($_SESSION['email']=='assistant@assistant.com')))){ ?>
                <a href="../index.php" id="gauche"><img src="../img/logo.png " alt="logo"></a>
            <?php } else { ?>
                <a id="gauche"><img src="../img/logo.png " alt="logo"></a>
            <?php } ?>

        <div id="milieu">
            <ul id="navbar">
                <?php if((isset($_SESSION['connected'])) && ($_SESSION['email']=='admin@admin.com')){ ?>
                        <li><a href="admin_commandes.php">Commandes</a></li>
                        <li><a href="admin_retour.php">Retour</a></li>
                <?php } else if((isset($_SESSION['connected'])) && $_SESSION['email']=='assistant@assistant.com'){ ?>
                        <li><a href="assist.php">Assistance</a></li>
                    <?php } else{ ?>
                        <li><a href="../index.php">Accueil</a></li>
                        <li><a href="./produits.php">Produits</a></li>
                        <li><a href="./assistance.php">Assistance</a></li>
                        <li><a href="./retour.php">Retour</a></li>
                   <?php } ?>
                
            </ul>
        </div>

        <div id="droite">
            <a href="seconnecter.php"><img src="../img/se-connecter.png" class="active-png" alt="connexion-img"></a>
            <?php if(isset($_SESSION['connected'])){ ?>
                <a href="seconnecter.php" class="active"><?php echo $_SESSION['prenom'] ?></a>
            <?php }?>
            <?php if(!(isset($_SESSION['connected']) && (($_SESSION['email']=='admin@admin.com') || ($_SESSION['email']=='assistant@assistant.com')))){ ?>
                <a href="../pages/panier.php"><img src="../img/panier.png" alt="panier-img"></a>
            <?php } ?>
        </div>
        
        
    </section>

    <section class="tel-connecter">
        <section class="login-form">
            <?php if(!isset($_SESSION['connected'])) { ?>
                <h3>Se Connecter</h3>
                <form action="seconnecter.php" method="POST">

                    <label for="email">Email <span class="etoile">*</span></label>
                    <input type="email" id="email" name="email" required>
            
                    <label for="password">Mot de passe <span class="etoile">*</span></label>
                    <input type="password" id="password" name="mdp" required>
                    <button type="submit" name="se_connecter" class="btn">Se connecter</button>
                </form>
                <p>Vous n'avez pas de compte ? <a href="./inscription.php">Créer un compte</a></p>
            <?php } else{ ?>
                <h3>Compte</h3>
                <form action="seconnecter.php" method="POST">
                    <label><strong>Nom :</strong> <?php echo $_SESSION['nom'] ?></label>
                    <label><strong>Prenom :</strong> <?php echo $_SESSION['prenom'] ?></label>
                    <label><strong>Email :</strong> <?php echo $_SESSION['email'] ?></label>
                    <button type="submit" name="se_deconnecter" class="btn">Se deconnecter</button>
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
    <script src="../scripts/script.js"></script>
</body>
</html>