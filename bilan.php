<?php
/**
 * Page Bilan Financier - GESTION_BY_Orphelie
 * Affichage des dépenses totales avec différentes vues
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

// Requête pour les statistiques financières
if ($periode === 'all') {
    // Montant total
    $stmt = $pdo->query("SELECT SUM(prix) as montant_total, COUNT(*) as nombre_achats FROM achats");
    $stats = $stmt->fetch();
    
    // Dépenses par jour
    $stmt = $pdo->query("
        SELECT 
            date_achat,
            SUM(prix) as montant_jour,
            COUNT(*) as nombre_achats_jour
        FROM achats
        GROUP BY date_achat
        ORDER BY date_achat DESC
    ");
    $depensesParJour = $stmt->fetchAll();
    
} else {
    // Montant total pour la période
    $stmt = $pdo->prepare("
        SELECT SUM(prix) as montant_total, COUNT(*) as nombre_achats 
        FROM achats 
        WHERE date_achat BETWEEN :date_debut AND :date_fin
    ");
    $stmt->execute([
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin
    ]);
    $stats = $stmt->fetch();
    
    // Dépenses par jour pour la période
    $stmt = $pdo->prepare("
        SELECT 
            date_achat,
            SUM(prix) as montant_jour,
            COUNT(*) as nombre_achats_jour
        FROM achats
        WHERE date_achat BETWEEN :date_debut AND :date_fin
        GROUP BY date_achat
        ORDER BY date_achat DESC
    ");
    $stmt->execute([
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin
    ]);
    $depensesParJour = $stmt->fetchAll();
}

$montantTotal = $stats['montant_total'] ?? 0;
$nombreAchats = $stats['nombre_achats'] ?? 0;
$moyenneParAchat = $nombreAchats > 0 ? $montantTotal / $nombreAchats : 0;

// Trouver le jour avec le plus de dépenses
$jourMax = null;
if (!empty($depensesParJour)) {
    $jourMax = $depensesParJour[0];
    foreach ($depensesParJour as $jour) {
        if ($jour['montant_jour'] > $jourMax['montant_jour']) {
            $jourMax = $jour;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilan Financier - GESTION_BY_Orphelie</title>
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
                <li><a href="analyse.php">Analyse Top Produits</a></li>
                <li><a href="bilan.php" class="active">Bilan Financier</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="page-title"> Bilan Financier</h2>

            <!-- Filtres de période -->
            <div class="filters">
                <h3>Filtrer par période</h3>
                <form method="GET" action="bilan.php">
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

            <div style="background: #e8f5e9; padding: 15px 20px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #4caf50;">
                <p style="color: #333; font-weight: 600;">
                     Période analysée: <span style="color: #4caf50;"><?php echo $titrePeriode; ?></span>
                    <?php if ($periode !== 'all'): ?>
                        <span style="color: #666; font-weight: normal;">
                            (du <?php echo date('d/m/Y', strtotime($dateDebut)); ?> au <?php echo date('d/m/Y', strtotime($dateFin)); ?>)
                        </span>
                    <?php endif; ?>
                </p>
            </div>

            <?php if ($nombreAchats === 0): ?>
                <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 8px;">
                    <p style="font-size: 3em; margin-bottom: 20px;">💰</p>
                    <h3 style="color: #666; margin-bottom: 15px;">Aucune donnée pour cette période</h3>
                    <p style="color: #999; margin-bottom: 25px;">Essayez une autre période ou ajoutez des achats</p>
                    <a href="ajouter.php" class="btn"> Ajouter un achat</a>
                </div>
            <?php else: ?>
                <!-- Cartes de statistiques principales -->
                <div class="stats-container">
                    <div class="stat-card">
                        <h3> Montant Total</h3>
                        <div class="stat-value total-amount"><?php echo number_format($montantTotal, 0, ',', ' '); ?> FCFA</div>
                        <div class="stat-label">dépenses totales</div>
                    </div>

                    <div class="stat-card">
                        <h3> Nombre d'achats</h3>
                        <div class="stat-value"><?php echo number_format($nombreAchats, 0, ',', ' '); ?></div>
                        <div class="stat-label">achats effectués</div>
                    </div>

                    <div class="stat-card">
                        <h3> Moyenne par achat</h3>
                        <div class="stat-value"><?php echo number_format($moyenneParAchat, 0, ',', ' '); ?> FCFA</div>
                        <div class="stat-label">prix moyen</div>
                    </div>

                    <?php if ($jourMax): ?>
                    <div class="stat-card">
                        <h3> Journée record</h3>
                        <div class="stat-value" style="font-size: 1.5em;">
                            <?php echo number_format($jourMax['montant_jour'], 0, ',', ' '); ?> FCFA
                        </div>
                        <div class="stat-label">
                            le <?php echo date('d/m/Y', strtotime($jourMax['date_achat'])); ?>
                            (<?php echo $jourMax['nombre_achats_jour']; ?> achat<?php echo $jourMax['nombre_achats_jour'] > 1 ? 's' : ''; ?>)
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Dépenses par jour -->
                <?php if (!empty($depensesParJour)): ?>
                <div style="margin-top: 40px;">
                    <h3 style="color: #333; margin-bottom: 20px;"> Détail des dépenses par jour</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Nombre d'achats</th>
                                    <th>Montant du jour</th>
                                    <th>% du total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($depensesParJour as $jour): 
                                    $pourcentage = ($jour['montant_jour'] / $montantTotal) * 100;
                                ?>
                                    <tr>
                                        <td>
                                            <strong>
                                                <?php 
                                                $date = new DateTime($jour['date_achat']);
                                                echo $date->format('d/m/Y');
                                                
                                                $joursemaine = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                                                ?>
                                            </strong>
                                            <br>
                                            <span style="color: #999; font-size: 0.9em;">
                                                <?php echo $joursemaine[$date->format('w')]; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge primary">
                                                <?php echo $jour['nombre_achats_jour']; ?> achat<?php echo $jour['nombre_achats_jour'] > 1 ? 's' : ''; ?>
                                            </span>
                                        </td>
                                        <td class="amount">
                                            <?php echo number_format($jour['montant_jour'], 0, ',', ' '); ?> FCFA
                                        </td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div style="flex: 1; background: #e0e0e0; height: 20px; border-radius: 10px; overflow: hidden;">
                                                    <div style="width: <?php echo $pourcentage; ?>%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100%;"></div>
                                                </div>
                                                <span style="font-weight: bold; color: #667eea;">
                                                    <?php echo number_format($pourcentage, 1, ',', ' '); ?>%
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                
            <?php endif; ?>
        </main>
    </div>
</body>
</html>