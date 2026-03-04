<?php
require_once 'db.php';

// Получаем статьи из базы данных для слайдера (Секция 8)
$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 10");
$articles = $stmt->fetchAll();

// Задаем заголовок страницы для шапки
$pageTitle = "Главная | J.O.Y.";
require_once 'header.php';
?>

<!-- СЕКЦИЯ 1 (ГЛАВНАЯ) -->
<section id="section-1" class="section section-1">
    <h1 class="main-title">Пространство<br>для открытия</h1>
   <button class="main-button" onclick="location.href='#section-2'">Узнать больше</button>
    <div class="services">Сессии | Медитации | Закрытый клуб</div>
    <div class="scroll-down" onclick="document.getElementById('section-2').scrollIntoView({behavior: 'smooth'})"></div>
</section>

<!-- СЕКЦИЯ 2 (О КОМПАНИИ) -->
<section id="section-2" class="section section-2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="section-title">Просто открой себя</h2>
                <h3 class="subsection-title">О компании</h3>
                <p class="section-text">Цель компании J.O.Y Consulting ® - помочь вам раскрыть таланты и исцелить душевные раны, чтобы обрести радость, благодарность и принятие.</p>
                <p class="section-text">В команде - психологи, бизнес-консультанты, трансформационные фотографы, специалисты по ораторскому мастерству и арт-терапии с большим практическим опытом.</p>
                <div class="expand-link" onclick="toggleHiddenText()"><i class="fa fa-angle-down"></i> Развернуть</div>
                <div class="hidden-text" id="hiddenText">Наши специалисты помогут вам не только разобраться в себе, но и научат применять полученные знания в повседневной жизни. Мы используем комплексный подход, сочетающий современные психологические методики и проверенные временем практики.</div>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ 3 (ОБО МНЕ) -->
<section id="section-3" class="section section-3">
    <div class="container">
        <div class="quote-section">
            <p class="dissolve-quote">Жизнь – это непрерывное исследование, развитие и радость.</p>
            <p class="dissolve-quote">Правило двух "Р" - развитие и радость - уже сделало сотни людей осознаннее и счастливее.</p>
            <p class="dissolve-quote">И поверьте - радость откроется вам, как только вы сами откроете себя.</p>
        </div>
    </div>
    <div class="container">
        <div class="text-center mb-4">
            <div class="name-title">Меня зовут</div>
            <div class="name-subtitle">Мария Валенская</div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="about-panel">
                    <h3 class="about-title">Обо мне</h3>
                    <p class="about-text">Со мной вы сможете найти ответы на свои вопросы, исцелить душевные травмы и прийти к себе быстрее, чем с классическим психологом.</p>
                    <p class="about-text">Мой метод работы направлен на то, чтобы помочь вам раскрыть свой потенциал, разжечь искру внутри и решить все вопросы в сфере карьеры, личной жизни, финансов и самоопределения.</p>
                    <p class="about-text">На моих сессиях мы решаем проблему раз и навсегда за счет глубинной работы над проблемой, исцеления психотравм, поиска ваших точек опоры и внутренних ресурсов.</p>
                    <button class="detail-button" onclick="location.href='#section-4'">ПОДРОБНЕЕ</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ 4 (УСЛУГИ) -->
<section id="section-4" class="section services-section">
    <div class="services-title"><h2>НАЧНИТЕ СЕГОДНЯ</h2><h3>Услуги</h3></div>
    <div class="services-grid">
        <div class="service-card">
            <div class="service-icon"><img src="img/session.png" alt="Сессия"></div>
            <div class="service-content">
                <h4>Сессия</h4>
                <p>В моем офисе или онлайн<br><br>Получите ответы на свои вопросы и разберите сложные жизненные ситуации.</p>
                <button class="service-button" onclick="location.href='catalog.php'">подробнее</button>
            </div>
        </div>
        <div class="service-card">
            <div class="service-icon"><img src="img/meditation.png" alt="Медитации"></div>
            <div class="service-content">
                <h4>Медитации</h4>
                <p>В моем офисе или онлайн<br><br>Получите готовые медитации, направленные на то, чтобы восстановить внутреннее равновесие.</p>
                <button class="service-button" onclick="location.href='catalog.php'">подробнее</button>
            </div>
        </div>
        <div class="service-card">
            <div class="service-icon"><img src="img/club.png" alt="Закрытый клуб"></div>
            <div class="service-content">
                <h4>Закрытый клуб J.O.Y</h4>
                <p>Онлайн сообщество<br><br>Окружение единомышленников, постоянная поддержка и закрытые материалы.</p>
                <button class="service-button" onclick="location.href='catalog.php'">подробнее</button>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ 5 (КАК ПРОХОДИТ СЕССИЯ) -->
<section id="section-5" class="section section-5">
    <div class="container">
        <div class="row justify-content-center"><div class="col-lg-10 text-center"><h2 class="section-title">КАК ПРОХОДИТ СЕССИЯ</h2><h3 class="subsection-title">Процесс</h3></div></div>
        <div class="row align-items-center mb-5"><div class="col-lg-6 pr-lg-5"><h3 class="subsection-title">РАССЛАБЛЕНИЕ ЧЕРЕЗ МЕДИТАЦИЮ</h3><p class="section-text">В этом состоянии мозг замедляется, а подсознание бодрствует и выдает истинные ответы, прежние и наилучшие решения для вашей ситуации.</p><p class="section-text">Вы не успеваете что-то обдумать или придумать и начинаете находить ответы, соответствующие вашей истинной сути.</p></div><div class="col-lg-6 pl-lg-5"><img src="img/Untitled-21.png" alt="Процесс медитации" class="img-fluid"></div></div>
        <div class="row align-items-center mb-5 flex-lg-row-reverse"><div class="col-lg-6 pl-lg-5"><h3 class="subsection-title">ИНДИВИДУАЛЬНЫЕ РЕКОМЕНДАЦИИ</h3><p class="section-text">Я объясняю, что вам нужно делать, чтобы разрешить вашу ситуацию быстро и так, как нужно вашему внутреннему я.</p><p class="section-text">После сессии вы находите решение вашей ситуации, приходите к пониманию настоящего себя и осознаете, что нет ничего невозможного.</p></div><div class="col-lg-6 pr-lg-5"><img src="img/recommendations.png" alt="Индивидуальные рекомендации" class="img-fluid"></div></div>
        <div class="row align-items-center"><div class="col-lg-6 pr-lg-5"><h3 class="subsection-title">РАБОТА С ЗАПРОСОМ В МЕДИТАЦИИ</h3><p class="section-text">На этом этапе мы раскрываем ваши истинные желания, находящиеся в гармонии с организмом, исцеления и спектра возможностей.</p><p class="section-text">Мы прорабатываем вопросы процветания, почему нет денег, проблемы в отношениях, постоянную усталость.</p></div><div class="col-lg-6 pl-lg-5"><img src="img/meditation-work.png" alt="Работа с запросом" class="img-fluid"></div></div>
    </div>
</section>

<!-- СЕКЦИЯ 6 (РЕЗУЛЬТАТЫ) -->
<section id="section-6" class="section section-6">
    <div class="container">
        <div class="row justify-content-center"><div class="col-lg-10 text-center"><h2 class="section-title">В РЕЗУЛЬТАТЕ ВЫ</h2></div></div>
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-6 text-center mb-3"><div class="result-circle mx-auto" onclick="flipResult(this)"><div class="front"><img src="img/Frame.png" alt="Иконка результата 1"></div><div class="back">Осознаете свои истинные желания и потребности</div></div><h3 class="mt-3">Понимаете себя и свои истинные желания</h3></div>
            <div class="col-md-4 col-sm-6 text-center mb-3"><div class="result-circle mx-auto" onclick="flipResult(this)"><div class="front"><img src="img/Frame(1).png" alt="Иконка результата 2"></div><div class="back">Улучшаете коммуникацию и глубину отношений</div></div><h3 class="mt-3">Выводите отношения с родными и близкими на новый уровень</h3></div>
            <div class="col-md-4 col-sm-6 text-center mb-3"><div class="result-circle mx-auto" onclick="flipResult(this)"><div class="front"><img src="img/Frame(2).png" alt="Иконка результата 3"></div><div class="back">Находите корень проблемы и пути решения</div></div><h3 class="mt-3">Порабатываете проблемные ситуации раз и навсегда</h3></div>
            <div class="col-md-4 col-sm-6 text-center mb-3"><div class="result-circle mx-auto" onclick="flipResult(this)"><div class="front"><img src="img/Frame(4).png" alt="Иконка результата 4"></div><div class="back">Привлекаете новые финансовые возможности</div></div><h3 class="mt-3">Налаживаете финансовые потоки и становитесь богаче</h3></div>
            <div class="col-md-4 col-sm-6 text-center mb-3"><div class="result-circle mx-auto" onclick="flipResult(this)"><div class="front"><img src="img/Frame(3).png" alt="Иконка результата 5"></div><div class="back">Обретаете внутренний баланс и гармонию</div></div><h3 class="mt-3">Стаблилизируете своё внутреннее состояние</h3></div>
            <div class="col-md-4 col-sm-6 text-center mb-3"><div class="result-circle mx-auto" onclick="flipResult(this)"><div class="front"><img src="img/Frame(5).png" alt="Иконка результата 6"></div><div class="back">Открываете в себе скрытые ресурсы и потенциал</div></div><h3 class="mt-3">Чувствуете свою "супер силу", открываете неограниченный источник энергии</h3></div>
        </div>
      
        <div class="row justify-content-center mt-2">
            <div class="col-12 text-center">
                <!-- КНОПКА ЗАПИСИ: ЗАЩИЩЕНА JS-ФУНКЦИЕЙ -->
                <button class="main-button appointment-button-white" onclick="openAppointment(event)">Записаться на сессию</button>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ 7 (ОТЗЫВЫ) -->
<section id="section-7" class="section section-7">
    <div class="container">
        <div class="row justify-content-center mb-5"><div class="col-lg-10 text-center"><h2 class="section-title">КЛИЕНТЫ ОБО МНЕ</h2><h3 class="subsection-title">Отзывы</h3></div></div>
        <div class="row justify-content-center"><div class="col-lg-10"><div class="panel-container"><div class="text-panel"><div class="text-content"><h1>ВСТРЕЧАЕМСЯ<br>ЗДЕСЬ И СЕЙЧАС</h1><p>Все очные сессии проходят в центре Москвы, в стильном и уютном офисе в 5 минутах от м. Полянка. Во дворе есть удобная парковка.</p><p>Мы создали идеальную атмосферу для того, чтобы вам было максимально комфортно.</p>
        
        <!-- КНОПКА ЗАПИСИ: ЗАЩИЩЕНА JS-ФУНКЦИЕЙ -->
        <button class="detail-button testimonial-button" onclick="openAppointment(event)">Записаться</button>
        
        </div></div><div class="carousel-overlay"><div class="carousel"><div class="carousel-item active" style="background-image: url('img/slaider1.png');"></div><div class="carousel-item" style="background-image: url('img/slider2.png');"></div><div class="carousel-item" style="background-image: url('img/slaider3.png');"></div></div></div></div></div></div>
    </div>
</section>

<!-- СЕКЦИЯ 8 (ПУБЛИКАЦИИ - ДИНАМИЧЕСКИ ИЗ БД) -->
<section id="section-8" class="section section-8">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 text-center">
                <h2 class="section-title">ПУБЛИКАЦИИ В СМИ</h2>
                <h3 class="subsection-title">Наши публикации</h3>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="slider-wrapper">
                  
                    <div class="arrow left" onclick="slideLeft()">
                        <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                    </div>
                    
                    <!-- Контейнер слайдера (Статьи выводятся из БД) -->
                    <div class="slider-container">
                        <div class="slider" id="slider">
                            <?php if(count($articles) > 0): ?>
                                <?php foreach ($articles as $article): ?>
                                    <a href="article.php?id=<?= $article['id'] ?>">
                                        <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" onerror="this.src='img/Frame.png'">
                                    </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-center w-100" style="color:#5c4033; padding: 20px;">Новые публикации появятся в ближайшее время...</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="arrow right" onclick="slideRight()">
                        <svg viewBox="0 0 24 24"><path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ 9 (МЕДИТАЦИЯ БЕСПЛАТНО) -->
<section id="section-9" class="section-9">
    <div class="section-9__background"></div>
    <div class="section-9__content">
        <div class="container">
            <div class="row text-center"><div class="col-12"><h2 class="section-title">НАЧАТЬ — ПРОСТО</h2><h3 class="subsection-title">Начни с бесплатной медитации</h3></div></div>
            <div class="row align-items-center">
                <div class="col-lg-6 section-9__text">
                    <p class="section-text">Если вы не уверены, что готовы начать с полноценной сессии — начните с медитации, которую я даю прямо сейчас.</p>
                    <p class="section-text">Получите 6-минутную медитацию на активацию сердца, которая поможет вам расслабиться и восполнить свою энергию за считанные минуты.</p>
                    
                    <!-- ОТКРЫТИЕ ПРАВИЛЬНОГО МОДАЛЬНОГО ОКНА МЕДИТАЦИИ -->
                    <button class="main-button" onclick="document.getElementById('meditationModal').style.display='flex'">ПОЛУЧИТЬ МЕДИТАЦИЮ</button>
                    
                </div>
                <div class="col-lg-6 section-9__image"><img src="img/tel.png" alt="Медитация" class="img-fluid"></div>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ 10 (КОНТАКТЫ) -->
<section id="section-10" class="section section-10">
    <div class="container">
        <div class="row justify-content-center text-center mb-5"><div class="col-lg-8"><h2 class="section-title">ОСТАЛИСЬ ВОПРОСЫ?</h2><h3 class="subsection-title">Контакты</h3></div></div>
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0"><img src="img/Maskgroup.png" alt="Контакты" class="img-fluid"></div>
            <div class="col-lg-6">
                <div class="contact-text"><p class="section-text">Кураторы J.O.Y. готовы ответить на все вопросы, которые вас волнуют. Они подробно расскажут, как проходит сессия и чего стоит от неё ожидать.</p><p class="section-text">Нажмите на кнопку "Нужна консультация" и вы сразу попадёте в диалог с нами в Телеграме.</p><p class="section-text">При необходимости - можно связаться голосом.</p></div>
                <div class="contact-buttons mt-4 d-flex align-items-center">
                    <a href="#" class="consultation-button">НУЖНА КОНСУЛЬТАЦИЯ</a>
                    
                    <!-- КНОПКА ЗАПИСИ: ЗАЩИЩЕНА JS-ФУНКЦИЕЙ -->
                    <a href="#" class="appointment-button-white" onclick="openAppointment(event)">ЗАПИСАТЬСЯ НА СЕССИЮ</a>
                    
                </div>
                <div class="telegram-link mt-5"><div class="d-flex align-items-center"><span class="telegram-text">Также вы можете написать мне в Телеграм:</span></div><div class="d-flex align-items-center mt-2"><i class="fab fa-telegram-plane telegram-icon mr-2"></i><a href="#" class="telegram-username">@Volenskaya →</a></div></div>
            </div>
        </div>
    </div>
</section>

<?php 
// Подключаем подвал сайта (там лежат все модальные окна и скрипты)
require_once 'footer.php'; 
?>