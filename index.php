<?php
/**
 * Page d'accueil - GESTION_BY_Orphelie
 * Tableau de bord avec aperçu général
 */

require_once 'config/database.php';

// Récupération des statistiques
$pdo = getConnection();

// Nombre total d'achats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM achats");
$totalAchats = $stmt->fetch()['total'];

// Montant total dépensé
$stmt = $pdo->query("SELECT SUM(prix) as total FROM achats");
$montantTotal = $stmt->fetch()['total'] ?? 0;

// Dernier achat
$stmt = $pdo->query("SELECT nom_produit, prix, date_achat FROM achats ORDER BY date_achat DESC, id DESC LIMIT 1");
$dernierAchat = $stmt->fetch();

// Produit le plus acheté (sur tous les temps)
$stmt = $pdo->query("
    SELECT nom_produit, COUNT(*) as nombre 
    FROM achats 
    GROUP BY nom_produit 
    ORDER BY nombre DESC 
    LIMIT 1
");
$produitTop = $stmt->fetch();

// Achats du mois en cours
$stmt = $pdo->query("
    SELECT COUNT(*) as total, SUM(prix) as montant 
    FROM achats 
    WHERE YEAR(date_achat) = YEAR(CURDATE()) 
    AND MONTH(date_achat) = MONTH(CURDATE())
");
$statsMois = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - GESTION_BY_Orphelie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1> GESTION_BY_Orphelie</h1>
            <p>Gérez vos courses familiales intelligemment</p>
        </header>

        <nav>
            <ul>
                <li><a href="index.php" class="active">Accueil</a></li>
                <li><a href="ajouter.php">Ajouter un achat</a></li>
                <li><a href="historique.php">Historique</a></li>
                <li><a href="analyse.php">Analyse Top Produits</a></li>
                <li><a href="bilan.php">Bilan Financier</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="page-title">Tableau de bord</h2>

            <div class="stats-container">
                <div class="stat-card">
                    <h3> Total des achats</h3>
                    <div class="stat-value"><?php echo number_format($totalAchats, 0, ',', ' '); ?></div>
                    <div class="stat-label">achats enregistrés</div>
                </div>

                <div class="stat-card">
                    <h3> Montant total</h3>
                    <div class="stat-value"><?php echo number_format($montantTotal, 0, ',', ' '); ?> FCFA</div>
                    <div class="stat-label">dépenses totales</div>
                </div>

                <div class="stat-card">
                    <h3> Ce mois-ci</h3>
                    <div class="stat-value"><?php echo number_format($statsMois['total'], 0, ',', ' '); ?></div>
                    <div class="stat-label"><?php echo number_format($statsMois['montant'] ?? 0, 0, ',', ' '); ?> FCFA dépensés</div>
                </div>

                <div class="stat-card">
                    <h3> Produit star</h3>
                    <div class="stat-value" style="font-size: 1.5em;">
                        <?php 
                        if ($produitTop) {
                            echo htmlspecialchars($produitTop['nom_produit']); 
                        } else {
                            echo "Aucun";
                        }
                        ?>
                    </div>
                    <div class="stat-label">
                        <?php 
                        if ($produitTop) {
                            echo $produitTop['nombre'] . ' fois acheté';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <?php if ($dernierAchat): ?>
            <div style="margin-top: 40px;">
                <h3 style="color: #333; margin-bottom: 20px;"> Dernier achat enregistré</h3>
                <div class="stat-card">
                    <p style="font-size: 1.2em; margin-bottom: 10px;">
                        <strong><?php echo htmlspecialchars($dernierAchat['nom_produit']); ?></strong>
                    </p>
                    <p style="color: #666;">
                        Montant: <span class="amount"><?php echo number_format($dernierAchat['prix'], 0, ',', ' '); ?> FCFA</span>
                        &nbsp;|&nbsp;
                        Date: <?php echo date('d/m/Y', strtotime($dernierAchat['date_achat'])); ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>

            <div style="margin-top: 40px; text-align: center;">
                <a href="ajouter.php" class="btn"> Ajouter un nouvel achat</a>
            </div>
        </main>
    </div>
</body>
</html>