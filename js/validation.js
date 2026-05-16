document.addEventListener('DOMContentLoaded', function () {

    // ===== МАСКА ТЕЛЕФОНА =====
    // Автоматически форматирует: +7(999)999-99-99
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            let digits = this.value.replace(/\D/g, ''); // только цифры

            // Убираем лишние 7 или 8 в начале
            if (digits.startsWith('7')) digits = digits.slice(1);
            if (digits.startsWith('8')) digits = digits.slice(1);

            // Не больше 10 цифр после +7
            if (digits.length > 10) digits = digits.slice(0, 10);

            // Собираем маску +7(XXX)XXX-XX-XX
            let result = '+7';
            if (digits.length > 0) result += '(' + digits.slice(0, 3);
            if (digits.length >= 3) result += ')' + digits.slice(3, 6);
            if (digits.length >= 6) result += '-' + digits.slice(6, 8);
            if (digits.length >= 8) result += '-' + digits.slice(8, 10);

            this.value = result;
        });
    }

    // ===== ВАЛИДАЦИЯ ФОРМЫ РЕГИСТРАЦИИ =====
    const regForm = document.getElementById('registerForm');
    if (regForm) {
        regForm.addEventListener('submit', function (e) {
            const login     = document.getElementById('login').value.trim();
            const password  = document.getElementById('password').value;
            const full_name = document.querySelector('input[name="full_name"]').value.trim();
            const phone     = document.getElementById('phone').value.trim();
            const email     = document.querySelector('input[name="email"]').value.trim();

            if (!login || !password || !full_name || !phone || !email) {
                alert('Заполните все поля!');
                e.preventDefault(); return;
            }
            if (!/^[a-zA-Z0-9]{6,}$/.test(login)) {
                alert('Логин: только латиница и цифры, минимум 6 символов');
                e.preventDefault(); return;
            }
            if (password.length < 8) {
                alert('Пароль: минимум 8 символов');
                e.preventDefault(); return;
            }
            if (!/^[а-яёА-ЯЁ\s]+$/u.test(full_name)) {
                alert('ФИО: только кириллица и пробелы');
                e.preventDefault(); return;
            }
            if (!/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(phone)) {
                alert('Телефон: формат +7(XXX)XXX-XX-XX');
                e.preventDefault(); return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('Неверный формат email');
                e.preventDefault(); return;
            }
        });
    }

    // ===== ВАЛИДАЦИЯ ФОРМЫ ВХОДА =====
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            const login    = document.getElementById('login').value.trim();
            const password = document.getElementById('password').value.trim();
            if (!login || !password) {
                alert('Заполните все поля!');
                e.preventDefault();
            }
        });
    }

});
