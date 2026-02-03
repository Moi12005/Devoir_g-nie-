<?php
/**
 * Page Historique - GESTION_BY_Orphelie
 * Affichage de tous les achats triés par date (du plus récent au plus ancien)
 */

require_once 'config/database.php';

$pdo = getConnection();

// Récupération de tous les achats triés par date décroissante
$stmt = $pdo->query("
    SELECT id, nom_produit, prix, date_achat 
    FROM achats 
    ORDER BY date_achat DESC, id DESC
");

$achats = $stmt->fetchAll();

// Calcul du nombre total d'achats
$totalAchats = count($achats);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique - GESTION_BY_Orphelie</title>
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
                <li><a href="historique.php" class="active">Historique</a></li>
                <li><a href="analyse.php">Analyse Top Produits</a></li>
                <li><a href="bilan.php">Bilan Financier</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="page-title"> Historique des achats</h2>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <p style="color: #666; font-size: 1.1em;">
                    <strong><?php echo $totalAchats; ?></strong> achat<?php echo $totalAchats > 1 ? 's' : ''; ?> enregistré<?php echo $totalAchats > 1 ? 's' : ''; ?>
                </p>
                <a href="ajouter.php" class="btn" style="padding: 10px 20px; font-size: 1em;"> Nouvel achat</a>
            </div>

            <?php if (empty($achats)): ?>
                <div style="text-align: center; padding: 60px 20px; background: #f8f9fa; border-radius: 8px;">
                    <p style="font-size: 3em; margin-bottom: 20px;"></p>
                    <h3 style="color: #666; margin-bottom: 15px;">Aucun achat enregistré</h3>
                    <p style="color: #999; margin-bottom: 25px;">Commencez par ajouter votre premier achat !</p>
                    <a href="ajouter.php" class="btn"> Ajouter un achat</a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Date d'achat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($achats as $index => $achat): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><strong><?php echo htmlspecialchars($achat['nom_produit']); ?></strong></td>
                                    <td class="amount"><?php echo number_format($achat['prix'], 0, ',', ' '); ?> FCFA</td>
                                    <td>
                                        <?php 
                                        $date = new DateTime($achat['date_achat']);
                                        echo $date->format('d/m/Y');
                                        
                                        // Affichage du jour de la semaine
                                        $joursemaine = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                                        echo ' <span style="color: #999; font-size: 0.9em;">(' . $joursemaine[$date->format('w')] . ')</span>';
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <h3 style="color: #667eea; margin-bottom: 15px;"> Résumé</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div>
                            <p style="color: #666;">Nombre total d'achats</p>
                            <p style="font-size: 1.8em; font-weight: bold; color: #333;"><?php echo $totalAchats; ?></p>
                        </div>
                        <div>
                            <p style="color: #666;">Montant total</p>
                            <p style="font-size: 1.8em; font-weight: bold; color: #667eea;">
                                <?php 
                                $montantTotal = array_sum(array_column($achats, 'prix'));
                                echo number_format($montantTotal, 0, ',', ' '); 
                                ?> FCFA
                            </p>
                        </div>
                        <div>
                            <p style="color: #666;">Prix moyen par achat</p>
                            <p style="font-size: 1.8em; font-weight: bold; color: #764ba2;">
                                <?php 
                                $prixMoyen = $totalAchats > 0 ? $montantTotal / $totalAchats : 0;
                                echo number_format($prixMoyen, 0, ',', ' '); 
                                ?> FCFA
                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>