<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos d'Elno</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ballet:opsz@16..72&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <link href="global.css" rel="stylesheet">
    <link href="about.css" rel="stylesheet">
</head>
<body>
    <?php require __DIR__ . "/../templates/header.php" ; ?>
    <main>
        <h1 class="about-h1">Qui sommes-nous ?</h1>
        <p class="about-intro">Deux musiciens, deux parcours, une même envie, faire de vos événements des moments qui résonnent.</p>

        <section class="about-member">

            <div class="about-photo">
                <img src="images/ninosolo.jpg" alt="Nino, guitariste et bassiste d'Elno">
            </div>

            <div class="about-content">
                <h2 class="about-name">Nino</h2>
                <ul class="about-tags">
                    <li>guitare</li>
                    <li>basse</li>
                    <li>composition</li>
                </ul>

                <p class="about-text">Guitariste, bassiste, compositeur et interprète, Nino est baigné depuis toujours dans la musique. Fort de ses plus de 15 années de pratique, il explore de nombreux genres musicaux en passant par le rock, le jazz, la pop et le métal et enrichit son vocabulaire artistique. Il saura retranscrire en musique la sensibilité et l'énergie dont vous aurez besoin pour vos événements au sein d'Elno.</p>
            </div>
        </section>

        <div class="about-separator" aria-hidden="true">♪</div>

        <section class="about-member about-member-reverse">

            <div class="about-photo">
                <img src="images/elliottsolo.jpg" alt="Elliott, chanteur et guitariste d'Elno">
            </div>

            <div class="about-content">
                <h2 class="about-name">Elliott</h2>
                <ul class="about-tags">
                    <li>chant</li>
                    <li>guitare</li>
                    <li>basse</li>
                </ul>

                <p class="about-text">Elliott, passionné de musique et de pratique instrumentale dès l'âge de 3 ans, a passé sa vie à apprendre de nouveaux instruments. Du violon à la batterie en passant par le piano, le musicien d'origine canadienne nourrit sa curiosité musicale de manière constante. D'abord étudiant en musicologie, puis, plus récemment au conservatoire, Elliott se spécialise au chant en musiques actuelles, apprenant à toucher tous les styles, tels que le jazz, la folk, la soul ou le rock. Dans Elno, il cherche à mettre en œuvre sa technique au service de la musique et de l'émotion que vous recherchez.</p>
            </div>
        </section>

        <a href="rules.php" class="btn about-cta">Réserver</a>
    </main>
    <?php require __DIR__ . "/../templates/footer.php" ; ?>
</body>
</html>