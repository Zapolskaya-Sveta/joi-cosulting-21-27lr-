<?php
require_once 'db.php';
$user = getCurrentUser($pdo);
if (!$user) { header("Location: index.php"); exit; }

// --- ОБРАБОТЧИКИ ФОРМ КЛИЕНТА ---
// 1. Обновление профиля
if (isset($_POST['update_profile'])) {
    $stmt = $pdo->prepare("UPDATE users SET surname=?, name=?, patronymic=?, dob=?, place=?, hobby=? WHERE id=?");
    $stmt->execute([
        $_POST['surname'], 
        $_POST['name'], 
        $_POST['patronymic'], 
        $_POST['dob'], 
        $_POST['place'], 
        $_POST['hobby'], 
        $user['id']
    ]);
    header("Location: cabinet.php"); exit;
}

// --- ФУНКЦИИ АДМИНИСТРАТОРА ---
if ($user['role'] === 'admin') {
    
    // ПУБЛИКАЦИИ: Удаление
    if (isset($_GET['delete_post'])) {
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
        $stmt->execute([$_GET['delete_post']]);
        header("Location: cabinet.php"); exit;
    }

    // ПУБЛИКАЦИИ: Сохранение/Добавление
    if (isset($_POST['save_post'])) {
        $title = $_POST['title'];
        $short_desc = $_POST['short_desc'];
        $content = $_POST['content'];
        $id = $_POST['post_id'];
        
        $imagePath = $_POST['existing_image'] ?? 'img/Frame.png';
        if (!empty($_FILES['image']['name'])) {
            $target = "img/" . basename($_FILES['image']['name']);
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $imagePath = $target;
            }
        }

        if ($id) {
            $stmt = $pdo->prepare("UPDATE posts SET title=?, short_desc=?, content=?, image=? WHERE id=?");
            $stmt->execute([$title, $short_desc, $content, $imagePath, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO posts (title, short_desc, content, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $short_desc, $content, $imagePath]);
        }
        header("Location: cabinet.php"); exit;
    }

    // ТОВАРЫ: Удаление
    if (isset($_GET['delete_product'])) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$_GET['delete_product']]);
        header("Location: cabinet.php"); exit;
    }

    // ТОВАРЫ: Добавление/Редактирование
    if (isset($_POST['save_product'])) {
        $title = $_POST['title'];
        $price = $_POST['price'];
        $desc = $_POST['description'];
        $cat = $_POST['category'];
        $id = $_POST['product_id'];
        
        $imagePath = $_POST['existing_image'] ?? 'img/Frame.png';
        if (!empty($_FILES['image']['name'])) {
            $target = "img/" . basename($_FILES['image']['name']);
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $imagePath = $target;
            }
        }

        if ($id) {
            $stmt = $pdo->prepare("UPDATE products SET title=?, price=?, description=?, image=?, category=? WHERE id=?");
            $stmt->execute([$title, $price, $desc, $imagePath, $cat, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (title, price, description, image, category) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $price, $desc, $imagePath, $cat]);
        }
        header("Location: cabinet.php"); exit;
    }
    
    // ПОЛЬЗОВАТЕЛИ: Удаление
    if (isset($_GET['delete_user'])) {
        if ($_GET['delete_user'] != $user['id']) { // Защита от удаления себя
             $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
             $stmt->execute([$_GET['delete_user']]);
        }
        header("Location: cabinet.php"); exit;
    }

    // ЗАЯВКИ: Назначение времени + Отправка письма
    if (isset($_POST['assign_time'])) {
        $appId = $_POST['app_id'];
        $time = $_POST['time'];
        
        $stmt = $pdo->prepare("UPDATE appointments SET appointment_time=?, status='assigned' WHERE id=?");
        $stmt->execute([$time, $appId]);

        $stmt = $pdo->prepare("SELECT u.email, u.name, a.topic FROM appointments a JOIN users u ON a.user_id = u.id WHERE a.id = ?");
        $stmt->execute([$appId]);
        $client = $stmt->fetch();

        if ($client && !empty($client['email'])) {
            $to = $client['email'];
            $subject = "Ваша запись подтверждена | J.O.Y.";
            $niceDate = date('d.m.Y в H:i', strtotime($time));
            $message = "Здравствуйте, {$client['name']}! Заявка по теме «{$client['topic']}» подтверждена. Ждем вас: $niceDate.";
            $headers = "Content-type: text/html; charset=utf-8\r\nFrom: J.O.Y. Admin <admin@joy.com>\r\n";
            mail($to, $subject, $message, $headers);
        }
        header("Location: cabinet.php"); exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный Кабинет | J.O.Y.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Tenor+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="joy.css">
    <script>
        // Передаем статус авторизации в JS для правильной работы корзины
        const isLoggedIn = true; 
    </script>
</head>
<body class="cabinet-body">

<div class="cabinet-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="logo-link"><img src="img/Frame.svg" alt="J.O.Y." style="height: 30px;"></a>
        </div>
        <div class="user-card">
            <div class="avatar-circle"><i class="fas fa-user"></i></div>
            <h5 class="text-center"><?= htmlspecialchars($user['name']) ?></h5>
            <span class="badge badge-dark"><?= $user['role'] === 'admin' ? 'Администратор' : 'Клиент' ?></span>
        </div>

        <nav class="cabinet-nav">
            <?php if($user['role'] === 'admin'): ?>
                <p class="nav-title">АДМИНИСТРАТОР</p>
                <a href="#" class="nav-item active" onclick="showTab('admin-appointments', this)"><i class="fas fa-calendar-check"></i> Заявки</a>
                <a href="#" class="nav-item" onclick="showTab('admin-orders', this)"><i class="fas fa-shopping-bag"></i> Заказы товаров</a>
                <a href="#" class="nav-item" onclick="showTab('admin-products', this)"><i class="fas fa-box"></i> Товары</a>
                <a href="#" class="nav-item" onclick="showTab('admin-posts', this)"><i class="fas fa-newspaper"></i> Публикации</a>
                <a href="#" class="nav-item" onclick="showTab('admin-users', this)"><i class="fas fa-users"></i> Пользователи</a>
            <?php else: ?>
                <p class="nav-title">МОЙ КАБИНЕТ</p>
                <a href="#" class="nav-item active" onclick="showTab('profile', this)"><i class="far fa-id-card"></i> Профиль</a>
                <a href="#" class="nav-item" onclick="showTab('sessions', this)"><i class="far fa-calendar-check"></i> Мои записи</a>
                <a href="#" class="nav-item" onclick="showTab('cart', this)"><i class="fas fa-shopping-basket"></i> Корзина</a>
                <a href="#" class="nav-item" onclick="showTab('my-orders', this)"><i class="fas fa-history"></i> История покупок</a>
            <?php endif; ?>
            
            <div class="mt-auto border-top pt-3">
                <a href="index.php" class="nav-item"><i class="fas fa-home"></i> На главную</a>
                <a href="auth.php?action=logout" class="nav-item text-danger"><i class="fas fa-sign-out-alt"></i> Выход</a>
            </div>
        </nav>
    </aside>

    <main class="content-area">
        
        <!-- ======================= АДМИН ПАНЕЛЬ ======================= -->
        <?php if($user['role'] === 'admin'): ?>
        
        <!-- 1. ЗАЯВКИ -->
        <div id="tab-admin-appointments" class="content-tab">
            <h2 class="tab-title">Заявки клиентов</h2>
            <div class="card-panel">
                <?php 
                $apps = $pdo->query("SELECT a.*, u.surname, u.name, u.email as user_email FROM appointments a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC")->fetchAll();
                if(count($apps) == 0) echo "<p class='text-muted'>Заявок пока нет</p>";
                foreach($apps as $app): 
                    $clientName = $app['surname'] ? $app['surname'].' '.$app['name'] : $app['guest_name'];
                ?>
                <div class="appoint-card p-3 mb-3 border rounded shadow-sm bg-white">
                    <div class="d-flex justify-content-between flex-wrap">
                        <div>
                            <h5 style="color: #E0C6AD; font-weight: bold;"><?= htmlspecialchars($app['topic']) ?></h5>
                            <p class="mb-1"><strong>От:</strong> <?= htmlspecialchars($clientName) ?> (<?= $app['user_email'] ? $app['user_email'] : 'Гость' ?>)</p>
                            <p class="mb-1"><strong>Телефон:</strong> <?= htmlspecialchars($app['guest_phone'] ?? $app['phone'] ?? '-') ?></p>
                            <p class="mb-1"><strong>Запрос:</strong> <?= htmlspecialchars($app['request_text']) ?></p>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <?php if($app['status'] == 'new'): ?>
                                <form method="POST" class="form-inline">
                                    <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                    <input type="datetime-local" name="time" class="form-control form-control-sm mr-2" required>
                                    <button type="submit" name="assign_time" class="btn btn-sm btn-primary">Назначить</button>
                                </form>
                            <?php else: ?>
                                <div class="text-success mt-1">Назначено: <?= date('d.m.Y H:i', strtotime($app['appointment_time'])) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 2. ЗАКАЗЫ -->
        <div id="tab-admin-orders" class="content-tab" style="display:none;">
            <h2 class="tab-title">Заказы товаров</h2>
            <div class="card-panel">
                <?php
                $orders = $pdo->query("SELECT o.*, u.surname, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
                if(count($orders) == 0) echo "Нет заказов";
                foreach($orders as $order):
                ?>
                <div class="border rounded p-3 mb-3 bg-white">
                    <div class="d-flex justify-content-between">
                        <h5>Заказ #<?= $order['id'] ?> <small class="text-muted">от <?= date('d.m.Y', strtotime($order['created_at'])) ?></small></h5>
                        <span class="badge badge-success" style="font-size: 1rem;"><?= $order['total_price'] ?> руб.</span>
                    </div>
                    <p class="mb-1">Клиент: <strong><?= htmlspecialchars($order['surname'].' '.$order['name']) ?></strong> (<?= $order['email'] ?>)</p>
                    <hr>
                    <ul class="mb-0">
                        <?php
                        $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
                        $items->execute([$order['id']]);
                        while($item = $items->fetch()):
                        ?>
                        <li><?= htmlspecialchars($item['product_title']) ?> - <?= $item['price'] ?> руб.</li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 3. ТОВАРЫ -->
        <div id="tab-admin-products" class="content-tab" style="display: none;">
            <h2 class="tab-title">Управление товарами</h2>
            <div class="card-panel">
                <button class="btn btn-success mb-4" onclick="editProduct(null)">+ Добавить товар</button>
                <div id="productFormBlock" class="mb-4 p-4 border rounded" style="display:none; background: #fff8f3;">
                    <h4 id="formTitle" class="mb-3">Добавление товара</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" id="prodId">
                        <input type="hidden" name="existing_image" id="prodImgOld">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Название</label><input type="text" name="title" id="prodTitle" class="form-control joy-input" required></div>
                            <div class="col-md-6 mb-3"><label>Цена (руб)</label><input type="number" name="price" id="prodPrice" class="form-control joy-input" required></div>
                        </div>
                        <div class="mb-3">
                            <label>Категория</label>
                            <select name="category" id="prodCat" class="form-control joy-select">
                                <option value="general">Общее</option><option value="meditation">Медитации</option><option value="course">Курсы</option><option value="club">Клуб</option><option value="consultation">Консультации</option>
                            </select>
                        </div>
                        <div class="mb-3"><label>Описание</label><textarea name="description" id="prodDesc" class="form-control joy-input" rows="3"></textarea></div>
                        <div class="mb-3"><label>Изображение</label><input type="file" name="image" class="form-control-file"></div>
                        <button type="submit" name="save_product" class="btn btn-primary">Сохранить</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('productFormBlock').style.display='none'">Отмена</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light"><tr><th>Фото</th><th>Название</th><th>Категория</th><th>Цена</th><th>Действия</th></tr></thead>
                        <tbody>
                        <?php 
                        $prods = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
                        foreach($prods as $p): 
                        ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($p['image']) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px;" onerror="this.src='img/Frame.png'"></td>
                            <td><?= htmlspecialchars($p['title']) ?></td>
                            <td><span class="badge badge-info"><?= $p['category'] ?? 'general' ?></span></td>
                            <td><?= $p['price'] ?> руб.</td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick='editProduct(<?= json_encode($p) ?>)'>Ред.</button>
                                <a href="?delete_product=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить этот товар?')">Уд.</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 4. ПУБЛИКАЦИИ (БЛОГ) -->
        <div id="tab-admin-posts" class="content-tab" style="display: none;">
            <h2 class="tab-title">Управление публикациями</h2>
            <div class="card-panel">
                <button class="btn btn-success mb-4" onclick="editPost(null)">+ Написать статью</button>
                <div id="postFormBlock" class="mb-4 p-4 border rounded" style="display:none; background: #fff8f3;">
                    <h4 id="postFormTitle" class="mb-3">Новая статья</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="post_id" id="postId">
                        <input type="hidden" name="existing_image" id="postImgOld">
                        <div class="mb-3"><label>Заголовок</label><input type="text" name="title" id="postTitle" class="form-control joy-input" required></div>
                        <div class="mb-3"><label>Краткое описание (для карточки)</label><textarea name="short_desc" id="postShortDesc" class="form-control joy-input" rows="2"></textarea></div>
                        <div class="mb-3"><label>Полный текст статьи (можно использовать HTML теги, например &lt;p&gt;текст&lt;/p&gt;)</label><textarea name="content" id="postContent" class="form-control joy-input" rows="6" required></textarea></div>
                        <div class="mb-3"><label>Обложка статьи</label><input type="file" name="image" class="form-control-file"></div>
                        <button type="submit" name="save_post" class="btn btn-primary">Опубликовать</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('postFormBlock').style.display='none'">Отмена</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light"><tr><th>Фото</th><th>Заголовок</th><th>Дата</th><th>Действия</th></tr></thead>
                        <tbody>
                        <?php 
                        $posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
                        foreach($posts as $post): 
                        ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($post['image']) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:5px;"></td>
                            <td><?= htmlspecialchars($post['title']) ?></td>
                            <td><?= date('d.m.Y', strtotime($post['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick='editPost(<?= json_encode($post) ?>)'>Ред.</button>
                                <a href="?delete_post=<?= $post['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить статью?')">Уд.</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- 5. ПОЛЬЗОВАТЕЛИ (ИСПРАВЛЕНА ОШИБКА И КНОПКА УДАЛЕНИЯ) -->
        <div id="tab-admin-users" class="content-tab" style="display:none;">
             <h2 class="tab-title">Пользователи</h2>
             <div class="card-panel">
                 <div class="table-responsive">
                     <table class="table table-striped">
                         <thead>
                             <tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Email</th><th>Роль</th><th>Действия</th></tr>
                         </thead>
                         <tbody>
                         <?php 
                         $usersList = $pdo->query("SELECT * FROM users")->fetchAll();
                         foreach($usersList as $u):
                         ?>
                         <tr>
                             <td><?= $u['id'] ?></td>
                             <td><?= htmlspecialchars($u['surname'] ?? '') ?></td>
                             <td><?= htmlspecialchars($u['name'] ?? '') ?></td>
                             <td><?= htmlspecialchars($u['patronymic'] ?? '') ?></td>
                             <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                             <td><?= $u['role'] ?></td>
                             <td>
                                 <?php if($u['id'] != $user['id']): ?>
                                     <a href="?delete_user=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить пользователя <?= htmlspecialchars($u['name']) ?>?')">Удалить</a>
                                 <?php else: ?>
                                     <span class="text-muted small">Это вы</span>
                                 <?php endif; ?>
                             </td>
                         </tr>
                         <?php endforeach; ?>
                         </tbody>
                     </table>
                 </div>
             </div>
        </div>
        
        <?php else: ?>
        
        <!-- ======================= КАБИНЕТ КЛИЕНТА ======================= -->
        
        <!-- ПРОФИЛЬ -->
        <div id="tab-profile" class="content-tab">
            <h2 class="tab-title">Профиль</h2>
            <div class="card-panel">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-3"><label>Фамилия</label><input type="text" name="surname" value="<?= htmlspecialchars($user['surname'] ?? '') ?>" class="form-control joy-input"></div>
                        <div class="col-md-4 mb-3"><label>Имя</label><input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" class="form-control joy-input"></div>
                        <div class="col-md-4 mb-3"><label>Отчество</label><input type="text" name="patronymic" value="<?= htmlspecialchars($user['patronymic'] ?? '') ?>" class="form-control joy-input"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Email (Логин)</label><input type="text" value="<?= htmlspecialchars($user['email']) ?>" class="form-control joy-input" disabled></div>
                        <div class="col-md-6 mb-3"><label>Дата рождения</label><input type="date" name="dob" value="<?= $user['dob'] ?>" class="form-control joy-input"></div>
                    </div>
                    <div class="mb-3"><label>Место рождения</label><input type="text" name="place" value="<?= htmlspecialchars($user['place'] ?? '') ?>" class="form-control joy-input"></div>
                    <div class="mb-4"><label>Увлечения</label><textarea name="hobby" class="form-control joy-input" rows="3"><?= htmlspecialchars($user['hobby'] ?? '') ?></textarea></div>
                    <button type="submit" name="update_profile" class="main-button small-btn">Сохранить изменения</button>
                </form>
            </div>
        </div>

        <!-- ЗАПИСИ КЛИЕНТА -->
        <div id="tab-sessions" class="content-tab" style="display:none;">
            <h2 class="tab-title">Мои Записи</h2>
            <div class="card-panel">
                <?php 
                $myApps = $pdo->prepare("SELECT * FROM appointments WHERE user_id=? ORDER BY created_at DESC");
                $myApps->execute([$user['id']]);
                if($myApps->rowCount() == 0) echo "<p class='text-muted'>У вас пока нет записей к специалисту.</p>";
                while($a = $myApps->fetch()):
                ?>
                <div class="p-3 mb-2 border rounded bg-light">
                    <strong><?= htmlspecialchars($a['topic']) ?></strong> <br>
                    Статус: <?= $a['status']=='assigned' ? '<b class="text-success">Назначено: '.date('d.m.Y H:i', strtotime($a['appointment_time'])).'</b>' : '<span class="text-warning">В обработке</span>' ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- КОРЗИНА -->
        <div id="tab-cart" class="content-tab" style="display: none;">
            <h2 class="tab-title">Корзина</h2>
            <div class="card-panel">
                <div id="cartItemsContainer"></div>
                <div class="mt-4 text-right pt-3 border-top" id="cartFooter">
                    <h4>Итого: <span id="cartTotal">0</span> руб.</h4>
                    <form action="submit_order.php" method="POST" id="orderForm" style="display:inline;">
                        <input type="hidden" name="cart_data" id="hiddenCartInput">
                        <button type="button" class="main-button small-btn" onclick="submitOrder()">Оформить заказ</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ИСТОРИЯ ПОКУПОК -->
        <div id="tab-my-orders" class="content-tab" style="display:none;">
            <h2 class="tab-title">История покупок</h2>
            <div class="card-panel">
                <?php
                $myOrders = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
                $myOrders->execute([$user['id']]);
                
                if($myOrders->rowCount() == 0) echo "<p class='text-muted'>Вы еще ничего не покупали.</p>";
                
                while($ord = $myOrders->fetch()):
                ?>
                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Заказ #<?= $ord['id'] ?></h5>
                            <small class="text-muted"><?= date('d.m.Y в H:i', strtotime($ord['created_at'])) ?></small>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-light" style="font-size: 1rem; display:block; margin-bottom:5px;">
                                <?= $ord['total_price'] ?> руб.
                            </span>
                            <a href="receipt.php?id=<?= $ord['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-file-invoice"></i> Чек
                            </a>
                        </div>
                    </div>
                    <ul class="mt-2 pl-3 mb-0" style="font-size: 0.9rem;">
                        <?php
                        $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
                        $items->execute([$ord['id']]);
                        while($i = $items->fetch()) echo "<li>{$i['product_title']}</li>";
                        ?>
                    </ul>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <?php endif; ?>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="joy.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('order_success')) {
            localStorage.removeItem('joyCart');
            alert('Ваш заказ успешно оформлен!');
            window.history.replaceState({}, document.title, window.location.pathname);
        }
        if (typeof renderCart === 'function') renderCart();
    });

    function submitOrder() {
        const cart = localStorage.getItem('joyCart');
        if (!cart || JSON.parse(cart).length === 0) {
            alert('Корзина пуста');
            return;
        }
        document.getElementById('hiddenCartInput').value = cart;
        document.getElementById('orderForm').submit();
    }

    function showTab(id, el) {
        document.querySelectorAll('.content-tab').forEach(d => d.style.display = 'none');
        document.getElementById('tab-' + id).style.display = 'block';
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
        if(el) el.classList.add('active');
        if(id === 'cart' && typeof renderCart === 'function') renderCart();
    }
    
    function editProduct(data) {
        document.getElementById('productFormBlock').style.display = 'block';
        if(data) {
            document.getElementById('formTitle').innerText = 'Редактирование товара';
            document.getElementById('prodId').value = data.id;
            document.getElementById('prodTitle').value = data.title;
            document.getElementById('prodPrice').value = data.price;
            document.getElementById('prodDesc').value = data.description;
            document.getElementById('prodImgOld').value = data.image;
            document.getElementById('prodCat').value = data.category || 'general';
        } else {
            document.getElementById('formTitle').innerText = 'Добавление товара';
            document.getElementById('productFormBlock').querySelector('form').reset();
            document.getElementById('prodId').value = '';
        }
        document.getElementById('productFormBlock').scrollIntoView({behavior: 'smooth'});
    }

    // НОВАЯ ФУНКЦИЯ ДЛЯ РЕДАКТИРОВАНИЯ СТАТЕЙ
    function editPost(data) {
        document.getElementById('postFormBlock').style.display = 'block';
        if(data) {
            document.getElementById('postFormTitle').innerText = 'Редактирование статьи';
            document.getElementById('postId').value = data.id;
            document.getElementById('postTitle').value = data.title;
            document.getElementById('postShortDesc').value = data.short_desc;
            document.getElementById('postContent').value = data.content;
            document.getElementById('postImgOld').value = data.image;
        } else {
            document.getElementById('postFormTitle').innerText = 'Новая статья';
            document.getElementById('postFormBlock').querySelector('form').reset();
            document.getElementById('postId').value = '';
        }
        document.getElementById('postFormBlock').scrollIntoView({behavior: 'smooth'});
    }
</script>
</body>
</html>