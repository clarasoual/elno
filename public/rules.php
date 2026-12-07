<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avant de réserver | Elno</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ballet:opsz@16..72&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <link href="global.css" rel="stylesheet">
    <link href="rules.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . "/../templates/header.php" ; ?>
<main>
<h1 class="rules-h1">Avant de réserver</h1>
<p class="rules-intro">Comment ça se passe, étape par étape.</p>

<ol class="timeline">
    <li class="timeline-step">
        <span class="timeline-number" aria-hidden="true">1</span>
        <div class="timeline-card">
            <h2 class="timeline-title">Vous envoyez votre demande</h2>
            <ul class="timeline-list">
                <li>Jusqu'à 2 ans à l'avance, à 150 km de Bordeaux maximum</li>
                <li>Le prix dépend du temps de jeu et du trajet</li>
                <li>Indiquez jusqu'à 2 chansons dans la description</li>
            </ul>
        </div>
    </li>

    <li class="timeline-step">
        <span class="timeline-number" aria-hidden="true">2</span>
        <div class="timeline-card">
            <h2 class="timeline-title">Elno vous appelle</h2>
            <ul class="timeline-list">
                <li>Sous 72h, pour vérifier votre demande et vous expliquer la suite</li>
                <li>Vous recevez ensuite un récapitulatif avec la marche à suivre pour confirmer la réservation</li>
            </ul>
        </div>
    </li>

        <li class="timeline-step">
        <span class="timeline-number" aria-hidden="true">3</span>
        <div class="timeline-card">
            <h2 class="timeline-title">Vous signez</h2>
            <p class="timeline-intro">Le devis vous est envoyé par Two Gold Fishes, l'association qui s'occupe des contrats et facturations d'Elno.</p>
            <ul class="timeline-list">
                <li>Signez le devis, et renvoyez le rider (la liste de ce dont Elno a besoin sur place) signé à Elno</li>
                <li>Particuliers : versez l'acompte sous 2 semaines</li>
            </ul>
            <span class="timeline-badge">Réservation confirmée</span>
        </div>
        <div class="timeline-note">
            <p class="timeline-note-title">Et si vos plans changent ?</p>
            <p>Annulation plus de 3 mois avant : acompte remboursé. Moins de 3 mois avant : acompte conservé.</p>
            <p>Report possible jusqu'à 3 mois avant, avec un nouveau devis.</p>
            <p>Si Elno doit annuler, tout vous est remboursé.</p>
        </div>
    </li>

    <li class="timeline-step">
        <span class="timeline-number" aria-hidden="true">4</span>
        <div class="timeline-card">
            <h2 class="timeline-title">Le jour J</h2>
            <ul class="timeline-list">
                <li>Elno arrive 2h avant de jouer</li>
                <li>À prévoir : un abri, des prises électriques, un espace pour le matériel et pour se poser, les repas</li>
            </ul>
        </div>
    </li>

    <li class="timeline-step">
        <span class="timeline-number" aria-hidden="true">5</span>
        <div class="timeline-card">
            <h2 class="timeline-title">Après l'événement</h2>
            <ul class="timeline-list">
                <li>Réglez le solde à Two Gold Fishes sous 1 mois (majoré en cas de retard)</li>
                <li>Laissez votre avis, si vous le souhaitez</li>
            </ul>
        </div>
    </li>
    
</ol>

<form action="booking.php" method="get" class="rules-form">
    <label for="accept-rules">
        <input type="checkbox" id="accept-rules" name="accept_rules" required>
        J'ai lu et j'accepte ces conditions.
    </label>

    <button type="submit" class="btn">Passer au formulaire</button>
</form>

</main>
<?php require __DIR__ . "/../templates/footer.php" ; ?>
</body>
</html>