<?php
require __DIR__ . '/../src/database.php';

$pdo = getPdo();
$duo = $pdo->query('SELECT name, description, price, photo FROM formulas ORDER BY id LIMIT 1')->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ballet:opsz@16..72&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <link href="global.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . "/../templates/header.php" ; ?>
    <main>
        <section class="hero">
            <h1 class="h1-title"><span class="hero-name">Bienvenue</span></h1>
            <p class="hero-subtitle">Duo musical pour <em>mariages, soirées privées<br>et événements professionnels</em></p>
            <a href="rules.php" class="btn">Réserver</a>
        </section>

        <section class="home-duo">
            <div class="home-duo-photo">
                <img src="<?= htmlspecialchars($duo['photo']) ?>" alt="Nino et Elliott">
            </div>

            <div class="home-duo-content">
                <h2 class="home-duo-title">Le duo</h2>
                <p class="home-duo-text"><?= htmlspecialchars($duo['description']) ?></p>
                <p class="home-duo-price">À partir de <?= htmlspecialchars($duo['price']) ?></p>
                <p class="home-duo-note">Le prix varie selon le temps de jeu et le trajet.</p>

                <a href="rules.php" class="btn">Réserver</a>
            </div>
        </section>
    </main>
    
<?php require __DIR__ . "/../templates/footer.php" ; ?>

</body>
</html>