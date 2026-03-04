<!-- СЕКЦИЯ 11 (ФУТЕР) -->
<section id="section-11" class="section section-11" style="background-image: url('img/фон11.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="footer-main">
            <div class="footer-row first-row">
                <div class="footer-logo"><a href="index.php" class="logo-link"><img src="img/Frame.svg" alt="Logo" class="logo"></a></div>
                <div class="footer-nav">
                    <a href="index.php#section-2" class="nav-link">О компании</a>
                    <a href="index.php#section-3" class="nav-link">Обо мне</a>
                    <a href="index.php#section-4" class="nav-link">Услуги</a>
                    <a href="index.php#section-6" class="nav-link">Как все будет?</a>
                    <a href="publications.php" class="nav-link">Публикации</a>
                    <a href="index.php#section-10" class="nav-link">КОНТАКТЫ</a>
                </div>
            </div>
            <div class="footer-row second-row">
                <div class="footer-legal"><a href="#" class="legal-link">Правовая информация о проекте</a></div>
                <div class="footer-contacts">
                    <div class="contact-phone">+7 (916)-900-11-88</div>
                    <div class="contact-address">Москва, Большая Полянка, 42</div>
                    <div class="contact-question">
                        <span>Задать вопрос</span>
                        <a href="#" class="social-icon telegram"><i class="fab fa-telegram-plane"></i></a>
                        <a href="#" class="social-icon whatsapp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-copyright">J.O.Y Consulting Group 2022 ©</div>
    </div>
</section>

<!-- 1. ПРАВИЛЬНОЕ Модальное окно Записи на сессию -->
<div class="modal-form" id="appointmentModal">
    <form class="form-container" action="submit_appointment.php" method="POST">
        <span class="close-btn" onclick="document.getElementById('appointmentModal').style.display='none'">&times;</span>
        <div class="form-title">ЗАПОЛНИТЕ ФОРМУ</div>
        <div class="mb-3">
            <select class="form-select" name="topic" id="appointTopic" required>
                <option value="" disabled selected>Что Вас беспокоит?</option>
                <option value="Тревожность">Тревожность</option>
                <option value="Депрессия">Депрессия</option>
                <option value="Отношения">Отношения</option>
                <option value="Общий вопрос">Общий вопрос</option>
            </select>
        </div>
        <div class="mb-3">
            <select class="form-select" name="age" id="appointAge" required>
                <option value="" disabled selected>Ваш возраст</option>
                <option value="18-25">18-25</option>
                <option value="26-35">26-35</option>
                <option value="36+">36+</option>
            </select>
        </div>
        <div class="mb-3">
            <textarea class="form-control" name="request" id="appointRequest" rows="4" placeholder="Опишите кратко ваш запрос на работу с психологом" required></textarea>
        </div>
        <div class="form-title" style="font-size: 16px; margin-top: 20px;">КАК С ВАМИ СВЯЗАТЬСЯ?</div>
        <div class="mb-3">
            <select class="form-select" name="contact" id="appointContact" required>
                <option value="" disabled selected>Куда удобнее вам написать</option>
                <option value="telegram">Telegram</option>
                <option value="whatsapp">WhatsApp</option>
            </select>
        </div>
        <div class="mb-3 phone-group">
            <select class="country-select" id="countrySelector">
                <option value="ru" selected>RU</option>
                <option value="by">BY</option>
            </select>
            <input type="tel" name="phone" class="form-control" id="phoneInput" placeholder="+7 (985) 640-87-70" required>
        </div>
        <div class="small-text" id="phoneNote">Телефон необходим только для того, чтобы психолог связался с вами в мессенджере</div>
        <div class="mb-3 mt-3">
            <input type="text" name="name" class="form-control" id="appointName" placeholder="Ваше Имя" required>
        </div>
        <button type="submit" class="submit-btn appointment-button" style="width:100%; border-radius:30px;">ЗАПИСАТЬСЯ НА СЕССИЮ</button>
        <a href="#" class="back-link" onclick="document.getElementById('appointmentModal').style.display='none'">Отмена</a>
    </form>
</div>

<!-- 2. ПРАВИЛЬНОЕ Модальное окно выбора Медитаций -->
<div class="modal-form" id="meditationModal">
    <div class="form-container" style="max-width: 1000px; padding: 0;">
        <span class="close-btn" onclick="closeMeditationModal()" style="z-index: 10; top: 20px; right: 20px;">&times;</span>
        <section class="meditation-section" style="margin:0; border-radius: 20px;">
            <h2>МЕДИТАЦИИ</h2>
            <p>Получите готовые медитации на:</p>
            <div class="options">
                <div class="option-container">
                    <div class="option" onclick="selectOption(this)" data-id="1"><img src="img/Frame(4).png" alt="Денежный поток"></div>
                    <div class="option-title">Увеличение денежного потока</div>
                </div>
                <div class="option-container">
                    <div class="option" onclick="selectOption(this)" data-id="2"><img src="img/Frame (6).png" alt="Исполнение желаний"></div>
                    <div class="option-title">Исполнение желаний</div>
                </div>
                <div class="option-container">
                    <div class="option" onclick="selectOption(this)" data-id="3"><img src="img/Group 194.png" alt="Активация сердца"></div>
                    <div class="option-title">Активация сердечного центра<br>для обретения баланса<br>и исцеления обид</div>
                </div>
            </div>
            <button class="submit-btn" onclick="addSelectedMeditationToCart()">Выбрать</button>
            
            <div class="description mt-4">Также вы можете заказать бесплатную медитацию, которая будет создана исключительно под ваш запрос. Такие медитации имеют гораздо больший эффект и попадают в самую точку.</div>
            <div class="bottom-blocks">
                <div class="block">
                    <h4>Стоимость индивидуальной медитации: 8 000 рублей</h4>
                    <button class="submit-btn" onclick="location.href='catalog.php'">ЗАКАЗАТЬ МЕДИТАЦИЮ</button>
                    <div class="link-text" onclick="location.href='catalog.php'" style="cursor: pointer;">Хочу приобрести другие готовые медитации</div>
                </div>
                <div class="block">
                    <h4>Получите готовую медитацию в подарок прямо сейчас</h4>
                    <button class="submit-btn">ПОЛУЧИТЬ В TELEGRAM</button>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- 3. ОКНО ВХОДА И РЕГИСТРАЦИИ -->
<div class="registration-form" id="registrationForm">
    <div class="registration-form-container">
        <span class="close-btn" onclick="closeAuthModal()">×</span>
        <div class="auth-tabs" style="display: flex; margin-bottom: 20px; border-bottom: 1px solid #ddd;">
            <div class="auth-tab active" id="tabLogin" onclick="toggleAuth('login')" style="flex: 1; text-align: center; padding: 10px; cursor: pointer; font-weight: bold;">Вход</div>
            <div class="auth-tab" id="tabRegister" onclick="toggleAuth('register')" style="flex: 1; text-align: center; padding: 10px; cursor: pointer;">Регистрация</div>
        </div>
        <form id="loginForm" action="auth.php" method="POST">
            <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="E-mail" required></div>
            <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Пароль" required></div>
            <button type="submit" name="login" class="btn btn-register">ВОЙТИ</button>
        </form>
        <form id="registerForm" action="auth.php" method="POST" style="display: none;">
            <div class="mb-3"><input type="text" name="surname" class="form-control" placeholder="Фамилия" required></div>
            <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="Имя" required></div>
            <div class="mb-3"><input type="text" name="patronymic" class="form-control" placeholder="Отчество"></div>
            <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="E-mail" required></div>
            <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Пароль" required></div>
            <button type="submit" name="register" class="btn btn-register">ЗАРЕГИСТРИРОВАТЬСЯ</button>
        </form>
    </div>
</div>

<!-- Toast-уведомление для корзины -->
<div id="toast" class="toast-notification">Товар добавлен в корзину</div>

<!-- БАННЕР COOKIE -->
<?php if(!isset($_COOKIE['joy_privacy'])): ?>
<div class="cookie-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-9 col-sm-12">
                <p class="mb-md-0 mb-2">Мы используем файлы cookie для улучшения работы сайта и анализа трафика. Продолжая использовать сайт, вы соглашаетесь с этим.</p>
            </div>
            <div class="col-md-3 col-sm-12 text-center text-md-right">
                <form method="POST">
                    <button type="submit" name="accept_cookies" class="main-button small-btn" style="min-width: auto; padding: 0.5rem 1.5rem;">Хорошо</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<script src="joy.js"></script>
</body>
</html>