<?php
/**
 * Page d'ajout d'un achat - GESTION_BY_Orphelie
 * Formulaire pour enregistrer un nouvel achat
 */

require_once 'config/database.php';

$message = '';
$messageType = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_produit = trim($_POST['nom_produit'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $date_achat = $_POST['date_achat'] ?? '';
    
    // Validation des données
    $errors = [];
    
    if (empty($nom_produit)) {
        $errors[] = "Le nom du produit est obligatoire.";
    }
    
    if (empty($prix) || !is_numeric($prix) || $prix <= 0) {
        $errors[] = "Le prix doit être un nombre positif.";
    }
    
    if (empty($date_achat)) {
        $errors[] = "La date d'achat est obligatoire.";
    }
    
    // Si pas d'erreurs, insertion dans la base de données
    if (empty($errors)) {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare("INSERT INTO achats (nom_produit, prix, date_achat) VALUES (:nom_produit, :prix, :date_achat)");
            
            $stmt->execute([
                ':nom_produit' => $nom_produit,
                ':prix' => $prix,
                ':date_achat' => $date_achat
            ]);
            
            $message = "✅ Achat ajouté avec succès !";
            $messageType = 'success';
            
            // Réinitialisation du formulaire
            $_POST = [];
            
        } catch (PDOException $e) {
            $message = "❌ Erreur lors de l'ajout : " . $e->getMessage();
            $messageType = 'error';
        }
    } else {
        $message = "❌ " . implode("<br>", $errors);
        $messageType = 'error';
    }
}

// Date par défaut (aujourd'hui)
$dateDefaut = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un achat - GESTION_BY_Orphelie</title>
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
                <li><a href="ajouter.php" class="active">Ajouter un achat</a></li>
                <li><a href="historique.php">Historique</a></li>
                <li><a href="analyse.php">Analyse Top Produits</a></li>
                <li><a href="bilan.php">Bilan Financier</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="page-title"> Ajouter un nouvel achat</h2>

            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="ajouter.php">
                <div class="form-group">
                    <label for="nom_produit">Nom du produit *</label>
                    <input 
                        type="text" 
                        id="nom_produit" 
                        name="nom_produit" 
                        placeholder="Ex: Pain, Lait, Tomates..."
                        value="<?php echo htmlspecialchars($_POST['nom_produit'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="prix">Prix (FCFA) *</label>
                    <input 
                        type="number" 
                        id="prix" 
                        name="prix" 
                        step="1" 
                        min="1"
                        placeholder="Ex: 500"
                        value="<?php echo htmlspecialchars($_POST['prix'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="date_achat">Date d'achat *</label>
                    <input 
                        type="date" 
                        id="date_achat" 
                        name="date_achat"
                        value="<?php echo htmlspecialchars($_POST['date_achat'] ?? $dateDefaut); ?>"
                        max="<?php echo date('Y-m-d'); ?>"
                        required
                    >
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn"> Enregistrer l'achat</button>
                    <a href="index.php" class="btn" style="background: #6c757d; margin-left: 10px;"> Retour</a>
                </div>
            </form>

            
        </main>
    </div>
</body>
</html>