<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Публикации | J.O.Y.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Tenor+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="joy.css">
</head>
<?php require_once 'header.php'; ?>

<section class="section" style="padding-top: 150px; padding-bottom: 100px; background: white;">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 text-center">
                <h2 class="section-title">ПУБЛИКАЦИИ В СМИ</h2>
                <h3 class="subsection-title">Наши публикации</h3>
            </div>
        </div>
        
        <div class="row publications-grid" id="publicationsList">
            <?php
            // Получаем статьи из БД
            $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
            while ($article = $stmt->fetch()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 15px;">
                    <img src="<?= htmlspecialchars($article['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($article['title']) ?>" 
                         style="border-radius: 15px 15px 0 0; height: 250px; object-fit: cover;" onerror="this.src='img/Frame.png'">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold" style="font-family: 'Tenor Sans', sans-serif;"><?= htmlspecialchars($article['title']) ?></h5>
                        <p class="card-text text-muted" style="font-family: 'Lato', sans-serif; flex-grow: 1;"><?= htmlspecialchars($article['short_desc']) ?></p>
                        <a href="article.php?id=<?= $article['id'] ?>" class="btn-link stretched-link" style="color: #E0C6AD; font-weight: bold; text-decoration: none;">Читать далее &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>