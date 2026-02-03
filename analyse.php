<?php
/**
 * Page Analyse Top Produits - GESTION_BY_Orphelie
 * Affichage des produits les plus achetés (en nombre d'occurrences)
 */

require_once 'config/database.php';

$pdo = getConnection();

// Période sélectionnée
$periode = $_GET['periode'] ?? 'all';
$dateDebut = '';
$dateFin = '';

// Définition des filtres de date selon la période
switch ($periode) {
    case 'semaine':
        $dateDebut = date('Y-m-d', strtotime('-7 days'));
        $dateFin = date('Y-m-d');
        $titrePeriode = "7 derniers jours";
        break;
    case 'mois':
        $dateDebut = date('Y-m-01');
        $dateFin = date('Y-m-d');
        $titrePeriode = "Ce mois";
        break;
    case 'trimestre':
        $dateDebut = date('Y-m-d', strtotime('-3 months'));
        $dateFin = date('Y-m-d');
        $titrePeriode = "3 derniers mois";
        break;
    case 'annee':
        $dateDebut = date('Y-01-01');
        $dateFin = date('Y-m-d');
        $titrePeriode = "Cette année";
        break;
    case 'all':
    default:
        $titrePeriode = "Toutes les périodes";
        break;
}

// Requête pour obtenir les produits les plus achetés
if ($periode === 'all') {
    $stmt = $pdo->query("
        SELECT 
            nom_produit,
            COUNT(*) as nombre_achats,
            SUM(prix) as montant_total,
            AVG(prix) as prix_moyen,
            MIN(date_achat) as premiere_achat,
            MAX(date_achat) as derniere_achat
        FROM achats
        GROUP BY nom_produit
        ORDER BY nombre_achats DESC, montant_total DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT 
            nom_produit,
            COUNT(*) as nombre_achats,
            SUM(prix) as montant_total,
            AVG(prix) as prix_moyen,
            MIN(date_achat) as premiere_achat,
            MAX(date_achat) as derniere_achat
        FROM achats
        WHERE date_achat BETWEEN :date_debut AND :date_fin
        GROUP BY nom_produit
        ORDER BY nombre_achats DESC, montant_total DESC
    ");
    $stmt->execute([
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin
    ]);
}

$produits = $stmt->fetchAll();
$totalProduits = count($produits);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyse Top Produits - GESTION_BY_Orphelie</title>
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
                <li><a href="index.php">Accueil</a></li>
                <li><a href="ajouter.php">Ajouter un achat</a></li>
                <li><a href="historique.php">Historique</a></li>
                <li><a href="analyse.php" class="active">Analyse Top Produits</a></li>
                <li><a href="bilan.php">Bilan Financier</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="page-title"> Analyse des Top Produits</h2>

            <!-- Filtres de période -->
            <div class="filters">
                <h3>Filtrer par période</h3>
                <form method="GET" action="analyse.php">
                    <div class="filter-row">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="periode">Sélectionner une période</label>
                            <select name="periode" id="periode" onchange="this.form.submit()">
                                <option value="all" <?php echo $periode === 'all' ? 'selected' : ''; ?>>Toutes les périodes</option>
                                <option value="semaine" <?php echo $periode === 'semaine' ? 'selected' : ''; ?>>7 derniers jours</option>
                                <option value="mois" <?php echo $periode === 'mois' ? 'selected' : ''; ?>>Ce mois</option>
                                <option value="trimestre" <?php echo $periode === 'trimestre' ? 'selected' : ''; ?>>3 derniers mois</option>
                                <option value="annee" <?php echo $periode === 'annee' ? 'selected' : ''; ?>>Cette année</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div style="background: #e8eaf6; padding: 15px 20px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #667eea;">
                <p style="color: #333; font-weight: 600;">
                     Période analysée: <span style="color: #667eea;"><?php echo $titrePeriode; ?></span>
                    <?php if ($periode !== 'all'): ?>
                        <span style="color: #666; font-weight: normal;">
                            (du <?php echo date('d/m/Y', strtotime($dateDebut)); ?> au <?php echo date('d/m/Y', strtotime($dateFin)); ?>)
                        </span>
                    <?php endif; ?>
                </p>
            </div>

            <?php if (empty($produits)): ?>
                <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 8px;">
                    <p style="font-size: 3em; margin-bottom: 20px;"></p>
                    <h3 style="color: #666; margin-bottom: 15px;">Aucune donnée pour cette période</h3>
                    <p style="color: #999; margin-bottom: 25px;">Essayez une autre période ou ajoutez des achats</p>
                    <a href="ajouter.php" class="btn"> Ajouter un achat</a>
                </div>
            <?php else: ?>
                <!-- Podium des 3 premiers -->
                <?php if ($totalProduits >= 1): ?>
                    <div style="margin-bottom: 40px;">
                        <h3 style="color: #333; margin-bottom: 25px; text-align: center;"> Podium des produits stars</h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                            <?php 
                            $medailles = ['', '', ''];
                            $couleurs = ['#FFD700', '#C0C0C0', '#CD7F32'];
                            for ($i = 0; $i < min(3, $totalProduits); $i++): 
                                $produit = $produits[$i];
                            ?>
                                <div class="stat-card" style="border-left-color: <?php echo $couleurs[$i]; ?>;">
                                    <h3 style="color: <?php echo $couleurs[$i]; ?>;">
                                        <?php echo $medailles[$i]; ?> Place #<?php echo $i + 1; ?>
                                    </h3>
                                    <div style="font-size: 1.8em; font-weight: bold; color: #333; margin: 15px 0;">
                                        <?php echo htmlspecialchars($produit['nom_produit']); ?>
                                    </div>
                                    <div style="font-size: 2em; font-weight: bold; color: #667eea; margin: 10px 0;">
                                        <?php echo $produit['nombre_achats']; ?> fois
                                    </div>
                                    <div style="color: #666; font-size: 0.95em;">
                                        Montant total: <?php echo number_format($produit['montant_total'], 0, ',', ' '); ?> FCFA
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tableau complet -->
                <h3 style="color: #333; margin-bottom: 20px;"> Classement complet (<?php echo $totalProduits; ?> produit<?php echo $totalProduits > 1 ? 's' : ''; ?>)</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Rang</th>
                                <th>Produit</th>
                                <th>Nombre d'achats</th>
                                <th>Montant total</th>
                                <th>Prix moyen</th>
                                <th>Période d'achat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produits as $index => $produit): ?>
                                <tr>
                                    <td>
                                        <strong style="font-size: 1.2em; color: #667eea;">
                                            #<?php echo $index + 1; ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($produit['nom_produit']); ?></strong>
                                        <?php if ($index < 3): ?>
                                            <span class="badge primary" style="margin-left: 10px;">TOP 3</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span style="font-size: 1.3em; font-weight: bold; color: #667eea;">
                                            <?php echo $produit['nombre_achats']; ?>
                                        </span> fois
                                    </td>
                                    <td class="amount">
                                        <?php echo number_format($produit['montant_total'], 0, ',', ' '); ?> FCFA
                                    </td>
                                    <td>
                                        <?php echo number_format($produit['prix_moyen'], 0, ',', ' '); ?> FCFA
                                    </td>
                                    <td style="font-size: 0.9em; color: #666;">
                                        Du <?php echo date('d/m/Y', strtotime($produit['premiere_achat'])); ?><br>
                                        au <?php echo date('d/m/Y', strtotime($produit['derniere_achat'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Statistiques globales -->
                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <h3 style="color: #667eea; margin-bottom: 15px;"> Statistiques de la période</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div>
                            <p style="color: #666;">Produits différents</p>
                            <p style="font-size: 1.8em; font-weight: bold; color: #333;"><?php echo $totalProduits; ?></p>
                        </div>
                        <div>
                            <p style="color: #666;">Total des achats</p>
                            <p style="font-size: 1.8em; font-weight: bold; color: #667eea;">
                                <?php echo array_sum(array_column($produits, 'nombre_achats')); ?>
                            </p>
                        </div>
                        <div>
                            <p style="color: #666;">Produit le plus acheté</p>
                            <p style="font-size: 1.3em; font-weight: bold; color: #764ba2;">
                                <?php echo htmlspecialchars($produits[0]['nom_produit']); ?><br>
                                <span style="font-size: 0.8em; color: #666;">(<?php echo $produits[0]['nombre_achats']; ?> fois)</span>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>