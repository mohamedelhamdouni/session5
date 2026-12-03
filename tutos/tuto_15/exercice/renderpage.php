
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <div class="header">
            <div class="main-icon">📖</div>

            <div>
                <h1>Ma bibliothèque</h1>
                <p>all books : <?= $allbooks ?> </p>
                     <p>disponible : <?=$allbooks -$undispo?> </p>
            </div>
        </div>



        <div class="books">

            <?php foreach($livres as $livre): ?>

                <div class="book">

                    <div class="book-icon">📘</div>

                    <div class="book-info">

                        <h2>
                            <?= htmlspecialchars($livre['titre']) ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($livre['auteur']) ?>

                            <span></span>

                            <?= htmlspecialchars($livre['categorie']) ?>

                            <span></span>

                            <?= htmlspecialchars((string)$livre['annee']) ?>
                        </p>

                    </div>

                    <?php if($livre['disponibilite'] == true): ?>

                        <div class="status available">
                            <span></span>
                            Disponible
                        </div>

                    <?php else: ?>

                        <div class="status borrowed">
                            <span></span>
                            Emprunté
                        </div>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</body>
</html>

