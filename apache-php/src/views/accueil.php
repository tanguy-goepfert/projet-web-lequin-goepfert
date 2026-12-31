<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les grimpos : accueil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/img/icone.jpg">
</head>
<body>
    <h1>Les grimpos</h1>
    <a href="" class="btn">Regarder la doc</a>
    <form action="/jeu">
        <button>JOUER</button>
    </form>
    <section>
        <h2>Hall of Fame</h2>
        <?php if (empty($scores)): ?>
            <p>Aucun score enregistré.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Rang</th><th>Pseudo</th><th>Score</th></tr></thead>
                <tbody>
                    <?php foreach ($scores as $i => $joueur): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($joueur['pseudo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $joueur['score'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</body>
</html>
