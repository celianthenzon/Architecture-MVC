<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog MVC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Mon Blog</h1>
        <nav><a href="/">Accueil</a></nav>
    </header>
    
    <main>
        
<article>
    <h2><?php echo htmlspecialchars($billet['BL_TITRE']); ?></h2>
    <p><small>Publié le : <?php echo htmlspecialchars($billet['BL_DATE']); ?></small></p>
    
    <p><?php echo nl2br(htmlspecialchars($billet['BL_CONTENU'])); ?></p>
</article>

<hr>

<h3>Commentaires</h3>

<?php if (empty($commentaires)): ?>
    <p>Aucun commentaire pour le moment. Soyez le premier à réagir !</p>
<?php else: ?>
    <?php foreach ($commentaires as $com): ?>
        <div class="commentaire">
            <strong><?php echo htmlspecialchars($com['COM_AUTEUR']); ?></strong> 
            <small>(le <?php echo htmlspecialchars($com['COM_DATE']); ?>)</small>
            <p><?php echo nl2br(htmlspecialchars($com['COM_CONTENU'])); ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<hr>

<h4>Ajouter un commentaire</h4>
<form method="POST" action="">
    <input type="hidden" name="action" value="ajouterCommentaire">
    
    <input type="hidden" name="billet_id" value="<?php echo $billet['BL_ID']; ?>">
    
    <div>
        <label for="auteur">Votre nom :</label><br>
        <input type="text" id="auteur" name="auteur" required>
    </div>
    <br>
    <div>
        <label for="contenu">Votre commentaire :</label><br>
        <textarea id="contenu" name="contenu" rows="5" required></textarea>
    </div>
    <br>
    <button type="submit">Envoyer mon commentaire</button>
</form>
        <?php echo $content; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> - Mon Blog MVC</p>
    </footer>
</body>
</html>