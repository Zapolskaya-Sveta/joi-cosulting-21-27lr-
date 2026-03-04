<?php
require_once 'db.php';
$id = $_GET['id'] ?? 1;
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();
if (!$article) die("Статья не найдена");
$user = getCurrentUser($pdo);
// Обработка добавления комментария
if (isset($_POST['add_comment']) && $user) {
    $stmt = $pdo->prepare("INSERT INTO comments (article_id, user_id, text, parent_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id, $user['id'], $_POST['text'], $_POST['parent_id'] ?: NULL]);
    header("Location: article.php?id=$id"); exit;
}
?>
<?php require_once 'header.php'; ?>
<!-- Белый фон и отступы -->
<section class="section" style="padding-top: 150px; padding-bottom: 100px; background: white;">
    <div class="container">
        <!-- Кнопка назад -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <a href="publications.php" style="color: #3D3935; text-decoration: none; display: inline-block; margin-bottom: 20px;">
                    &larr; Вернуться к списку
                </a>
            </div>
        </div>
        <!-- Заголовок и картинка -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="main-title text-center text-dark mb-4" style="font-size: 2.5rem; margin-top: 0;">
                    <?= htmlspecialchars($article['title']) ?>
                </h1>
                
                <img src="<?= $article['image'] ?>" class="article-image mb-5" 
                     style="width:100%; max-height: 400px; object-fit: cover; border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);" 
                     onerror="this.src='img/Frame.png'">
                
                <div class="article-content" style="font-family: 'Lato', sans-serif; line-height: 1.8; font-size: 1.1rem; color: #3D3935;">
                    <?= $article['content'] ?>
                </div>
            </div>
        </div>
        <hr style="margin: 3rem 0; border-color: #E0C6AD;">
        <!-- Комментарии -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h3 class="subsection-title mb-4">Комментарии</h3>
                
                <?php if($user): ?>
                    <form method="POST" class="mb-5">
                        <textarea name="text" class="form-control mb-3" rows="3" placeholder="Напишите ваш комментарий..." style="border-radius: 15px; border: 1px solid #E0C6AD;"></textarea>
                        <input type="hidden" name="parent_id" value="">
                        <button type="submit" name="add_comment" class="main-button small-btn">Отправить</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning mb-5">
                        Чтобы оставить комментарий, <a href="#" onclick="openAuthModal(event)">войдите или зарегистрируйтесь</a>.
                    </div>
                <?php endif; ?>
                <div class="comments-list">
                    <?php
                    $comments = $pdo->prepare("SELECT c.*, u.name, u.role FROM comments c JOIN users u ON c.user_id = u.id WHERE article_id=? AND parent_id IS NULL ORDER BY created_at DESC");
                    $comments->execute([$id]);
                    while($c = $comments->fetch()):
                    ?>
                    <div class="comment-item mb-4 pb-3" style="border-bottom: 1px solid #eee;">
                        <div class="d-flex justify-content-between mb-2">
                            <strong style="color: #3D3935;"><?= htmlspecialchars($c['name']) ?></strong>
                            <?php if($c['role']=='admin'): ?><span class="badge badge-warning" style="background:#E0C6AD; color:white;">Admin</span><?php endif; ?>
                            <span class="text-muted small"><?= date('d.m.Y', strtotime($c['created_at'])) ?></span>
                        </div>
                        <p class="mb-2"><?= htmlspecialchars($c['text']) ?></p>
                        
                        <?php if($user && $user['role'] == 'admin'): ?>
                            <button class="btn btn-link btn-sm p-0 text-muted" onclick="document.getElementById('reply-<?=$c['id']?>').style.display='block'">Ответить</button>
                            <form method="POST" id="reply-<?=$c['id']?>" style="display:none;" class="mt-3 ml-4">
                                <textarea name="text" class="form-control mb-2" placeholder="Ответ админа" style="border-radius: 10px;"></textarea>
                                <input type="hidden" name="parent_id" value="<?=$c['id']?>">
                                <button type="submit" name="add_comment" class="btn btn-sm btn-dark">Отправить</button>
                            </form>
                        <?php endif; ?>
                        <!-- Ответы -->
                        <?php
                        $replies = $pdo->prepare("SELECT c.*, u.name, u.role FROM comments c JOIN users u ON c.user_id = u.id WHERE parent_id=? ORDER BY created_at ASC");
                        $replies->execute([$c['id']]);
                        while($r = $replies->fetch()):
                        ?>
                        <div class="ml-4 mt-3 p-3 bg-light rounded" style="border-left: 3px solid #E0C6AD;">
                            <strong style="color: #3D3935;"><?= htmlspecialchars($r['name']) ?></strong>: 
                            <?= htmlspecialchars($r['text']) ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once 'footer.php'; ?>