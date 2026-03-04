<?php
require_once 'db.php';

// Проверяем, что данные пришли методом POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Получаем данные из формы (защищаем от лишних пробелов)
    $topic = trim($_POST['topic'] ?? 'Общий вопрос');
    $age = trim($_POST['age'] ?? 'Не указан');
    $request_text = trim($_POST['request'] ?? '');
    $contact = trim($_POST['contact'] ?? 'telegram');
    $phone = trim($_POST['phone'] ?? '');
    $name = trim($_POST['name'] ?? 'Аноним');
    
    // Проверяем, авторизован ли пользователь. Если да - берем его ID.
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    try {
        // Подготавливаем запрос к базе данных
        $sql = "INSERT INTO appointments (user_id, guest_name, guest_phone, topic, age, request_text, contact_method) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
                
        $stmt = $pdo->prepare($sql);
        
        // Выполняем запрос, передавая все 7 параметров
        $stmt->execute([
            $userId, 
            $name, 
            $phone, 
            $topic, 
            $age, 
            $request_text, 
            $contact
        ]);
        
        // Показываем успешное сообщение и возвращаем пользователя назад
        echo "<script>
                alert('Ваша заявка успешно отправлена! Ожидайте сообщения в $contact.'); 
                window.location.href = document.referrer;
              </script>";
              
    } catch (PDOException $e) {
        // В случае ошибки базы данных - выводим ее (поможет при отладке)
        die("Ошибка при сохранении заявки: " . $e->getMessage());
    }
} else {
    // Если кто-то попытался зайти на этот файл напрямую по ссылке
    header("Location: index.php");
    exit;
}
?>