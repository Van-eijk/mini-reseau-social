<?php 
    include "database/configdatabase.php";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseau social</title>

    <style>
        body { font-family: Arial; width: 60%; margin: auto; }
        .post { border: 1px solid #ccc; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Uploader, un document, une image ou une video</h1>

    <form method="post" action="uploadfile.php" enctype="multipart/form-data">
        <textarea name="content" placeholder="Exprimez-vous..." rows="3" cols="50"></textarea><br>
        <input type="file" name="file"><br><br>
        <button type="submit">Publier</button>
    </form>
    
    <?php 
        //Récupérer les posts
        $posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Mur des publications</h2>
    <?php foreach ($posts as $post): ?>
        <div class="post">
            <p><?= htmlspecialchars($post["content"]) ?></p>

            <?php if ($post["file_type"] === "image"): ?>
                <img src="<?= $post["file_path"] ?>" width="200">
            <?php elseif ($post["file_type"] === "video"): ?>
                <video src="<?= $post["file_path"] ?>" width="300" controls></video>
            <?php elseif ($post["file_type"] === "file"): ?>
                <a href="<?= $post["file_path"] ?>" target="_blank">Télécharger le fichier</a>
            <?php endif; ?>

            <p><small>Publié le <?= $post["created_at"] ?></small></p>
        </div>
    <?php endforeach; ?>

    
</body>
</html>