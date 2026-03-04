
document.addEventListener('DOMContentLoaded', function() {

    // --- ИНТЕРФЕЙС ГЛАВНОЙ ---
    const hamburger = document.getElementById('hamburger');
    const mobileNav = document.getElementById('mobileNav');
    if (hamburger && mobileNav) {
        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            mobileNav.classList.toggle('active');
            document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
        });
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                mobileNav.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // --- Плавный скролл ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const sectionId = this.getAttribute('href');
            if (sectionId && sectionId.includes('#')) {
                const id = sectionId.split('#')[1];
                const section = document.getElementById(id);
                if (section) {
                    e.preventDefault();
                    section.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // --- Высота секций (фон) ---
    function adjustSectionHeights() {
        const sections = document.querySelectorAll('.section');
        sections.forEach(section => {
            const style = window.getComputedStyle(section);
            const bgUrl = style.backgroundImage.slice(4, -1).replace(/"/g, "");
            if (bgUrl && bgUrl !== 'none' && !document.body.classList.contains('catalog-body')) {
                const bgImage = new Image();
                bgImage.src = bgUrl;
                bgImage.onload = function() {
                    if (window.innerWidth > 768) {
                        const aspectRatio = bgImage.height / bgImage.width;
                        const minHeight = window.innerWidth * aspectRatio;
                        section.style.minHeight = `${minHeight}px`;
                    } else {
                        section.style.minHeight = 'auto';
                    }
                };
            }
        });
    }
    adjustSectionHeights();
    window.addEventListener('resize', adjustSectionHeights);

    // --- Слайдер ---
    const slider = document.getElementById('slider');
    if (slider && slider.children.length > 0) {
        window.slideRight = function() {
            slider.style.transition = 'transform 0.5s ease';
            slider.style.transform = `translateX(-285px)`;
            setTimeout(() => {
                slider.appendChild(slider.children[0]);
                slider.style.transition = 'none';
                slider.style.transform = 'translateX(0)';
            }, 500);
        };
        window.slideLeft = function() {
            slider.style.transition = 'none';
            slider.insertBefore(slider.lastElementChild, slider.firstElementChild);
            slider.style.transform = `translateX(-285px)`;
            requestAnimationFrame(() => {
                slider.style.transition = 'transform 0.5s ease';
                slider.style.transform = 'translateX(0)';
            });
        };
    }

    // --- Анимация цитат ---
    const quotes = document.querySelectorAll('.dissolve-quote');
    if (quotes.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.3 });
        quotes.forEach(quote => observer.observe(quote));
    }

    // --- Маска телефона ---
    const phoneInput = document.getElementById('phoneInput');
    if (phoneInput && typeof IMask !== 'undefined') {
        const countrySelector = document.getElementById('countrySelector');
        let phoneMask = IMask(phoneInput, { mask: '+{7} (000) 000-00-00' });
        
        if (countrySelector) {
            countrySelector.addEventListener('change', function() {
                phoneMask.value = '';
                if (this.value === 'ru') {
                    phoneMask.updateOptions({ mask: '+{7} (000) 000-00-00' });
                    phoneInput.placeholder = "+7 (985) 640-87-70";
                } else {
                    phoneMask.updateOptions({ mask: '+{375} (00) 000-00-00' });
                    phoneInput.placeholder = "+375 (29) 923-46-32";
                }
            });
        }
    }

    // --- Закрытие модальных окон при клике вне ---
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-form') || e.target.classList.contains('registration-form')) {
            e.target.style.display = 'none';
            document.body.style.overflow = '';
        }
    });

    // --- КОРЗИНА: Инициализация ---
    updateCartCount();
    if (document.getElementById('cartItemsContainer')) {
        renderCart();
    }
});

/* 
   ХЕЛПЕРЫ И МОДАЛЬНЫЕ ОКНА */

// ЗАЩИТА: Открытие окна записи (только для авторизованных)
window.openAppointment = function(e) {
    if(e) e.preventDefault();
    // Проверяем переменную isLoggedIn, которая задается в header.php
    if (typeof isLoggedIn !== 'undefined' && !isLoggedIn) {
        alert("Для записи на сессию необходимо авторизоваться.");
        openAuthModal();
    } else {
        document.getElementById('appointmentModal').style.display = 'flex';
    }
}

window.closeMeditationModal = function() {
    const m = document.getElementById('meditationModal');
    if(m) { m.style.display = 'none'; document.body.style.overflow = ''; }
}

window.openAuthModal = function(e) { 
    if(e) e.preventDefault(); 
    const modal = document.getElementById('registrationForm');
    if(modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}
window.closeAuthModal = function() { 
    const modal = document.getElementById('registrationForm');
    if(modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

window.toggleAuth = function(type) {
    document.getElementById('loginForm').style.display = type === 'login' ? 'block' : 'none';
    document.getElementById('registerForm').style.display = type === 'register' ? 'block' : 'none';
    document.getElementById('tabLogin').style.borderBottom = type === 'login' ? '2px solid #E0C6AD' : 'none';
    document.getElementById('tabRegister').style.borderBottom = type === 'register' ? '2px solid #E0C6AD' : 'none';
}

window.flipResult = function(circle) { if(circle) circle.classList.toggle('flipped'); }

window.toggleHiddenText = function() {
    const t = document.getElementById('hiddenText');
    t.style.display = t.style.display === 'block' ? 'none' : 'block';
}

function showToast() {
    const t = document.getElementById('toast');
    if(t) { t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 3000); }
}

/* КОРЗИНА (Client-Side Storage) */
window.addToCart = function(id, title, price, image) {
    
    // ЗАЩИТА: Нельзя добавлять в корзину без авторизации
    if (typeof isLoggedIn !== 'undefined' && !isLoggedIn) {
        alert("Пожалуйста, авторизуйтесь или зарегистрируйтесь, чтобы добавлять товары в корзину.");
        openAuthModal();
        return;
    }

    let cart = JSON.parse(localStorage.getItem('joyCart')) || [];
    
    // Проверка на дубликаты
    if (cart.find(item => item.id === id)) {
        alert('Этот товар уже есть в корзине');
        return;
    }

    cart.push({ id, title, price, image });
    localStorage.setItem('joyCart', JSON.stringify(cart));
    
    updateCartCount();
    showToast();
}

window.updateCartCount = function() {
    const cart = JSON.parse(localStorage.getItem('joyCart')) || [];
    const el = document.getElementById('cartCount');
    if(el) {
        el.innerText = cart.length;
        el.style.display = cart.length > 0 ? 'inline-block' : 'none';
    }
}

window.renderCart = function() {
    const container = document.getElementById('cartItemsContainer');
    const totalEl = document.getElementById('cartTotal');
    if (!container) return;
    
    const cart = JSON.parse(localStorage.getItem('joyCart')) || [];
    container.innerHTML = '';
    let total = 0;
    
    if (cart.length === 0) {
        container.innerHTML = '<p class="text-center text-muted p-4">Ваша корзина пуста</p>';
    } else {
        cart.forEach((item, index) => {
            let p = parseInt(item.price);
            if(isNaN(p)) p = 0;
            total += p;
            
            container.innerHTML += `
                <div class="cart-item-row d-flex align-items-center border-bottom py-3">
                    <img src="${item.image}" class="cart-img" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; margin-right: 15px;" onerror="this.src='img/Frame.png'">
                    <div class="cart-info flex-grow-1">
                        <h6 class="mb-0 font-weight-bold">${item.title}</h6>
                        <span class="text-muted">${p} руб.</span>
                    </div>
                    <button class="btn btn-sm text-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>`;
        });
    }
    if(totalEl) totalEl.innerText = total;
}

window.removeFromCart = function(index) {
    let cart = JSON.parse(localStorage.getItem('joyCart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('joyCart', JSON.stringify(cart));
    renderCart();
    updateCartCount();
}

/* МЕДИТАЦИИ (ВЫБОР В МОДАЛКЕ)*/
window.selectOption = function(el) {
    document.querySelectorAll('.option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
}

window.addSelectedMeditationToCart = function() {
    const selected = document.querySelector('.option.selected');
    if (!selected) {
        alert('Пожалуйста, выберите медитацию (нажмите на кружок).');
        return;
    }
    const id = selected.getAttribute('data-id');
    const title = selected.nextElementSibling.innerText;
    const img = selected.querySelector('img').src;
    
    // Вызываем защищенную функцию addToCart
    addToCart(id, title, 1500, img);
    
    // Закрываем модальное окно только если товар добавился
    // (Если гость - addToCart сам остановит процесс и не закроет окно)
    if(typeof isLoggedIn !== 'undefined' && isLoggedIn) {
        closeMeditationModal();
    }
}