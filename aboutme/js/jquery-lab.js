console.log('jQuery подключена');
console.log('Версия:', $.fn.jquery);

// Задача 1. Изменение текста
$('#change-btn').click(function () {
    $('#message')
        .text('Я изучаю jQuery')
        .css({
            'color': 'green',
            'font-size': '20px'
        });
});

// Задача 2. Скрытие и показ
$('#hide-btn').click(function () {
    $('#info-box').hide();
});

$('#show-btn').click(function () {
    $('#info-box').show();
});

// Самостоятельно: кнопка «Переключить»
$('#toggle-btn').click(function () {
    $('#info-box').toggle();
});

// Задача 3. Работа с input
$('#hello-btn').click(function () {

    const name = $('#name-input').val().trim();

    if (name === '') {
        $('#hello-result')
            .text('Введите имя')
            .css('color', 'red');
    } else if (name.length < 2) {
        $('#hello-result')
            .text('Имя должно содержать минимум 2 символа')
            .css('color', 'red');
    } else {
        $('#hello-result')
            .text('Привет, ' + name + '!')
            .css('color', 'green');
    }

});

// Задача 4. AJAX
$('#load-btn').click(function () {

    $('#users').text('Загрузка...');

    $.ajax({
        url: 'https://jsonplaceholder.typicode.com/users',
        method: 'GET',

        success: function (data) {
            const users = data.users;
            $('#users').empty();
            $('<p>').text('Всего пользователей: ' + users.length).appendTo('#users');

            for (const user of users) {
                const card = $('<div>').addClass('card');
                $('<h3>').text(user.firstName + ' ' + user.lastName).appendTo(card);
                $('<p>').text('Email: ' + user.email).appendTo(card);
                $('<p>').text('Телефон: ' + user.phone).appendTo(card);
                $('<p>').text('Город: ' + user.address.city).appendTo(card);
                $('#users').append(card);
            }
        },

        error: function () {
            // Если сеть блокирует внешний API, показываем тестовые данные
            const users = [
                { name: 'Иван Петров', email: 'ivan@example.com', phone: '+7 900 111-22-33', address: { city: 'Чебоксары' } },
                { name: 'Анна Смирнова', email: 'anna@example.com', phone: '+7 900 444-55-66', address: { city: 'Москва' } },
                { name: 'Дмитрий Соколов', email: 'dima@example.com', phone: '+7 900 777-88-99', address: { city: 'Казань' } }
            ];

            $('#users').empty();
            $('<p>').text('Всего пользователей: ' + users.length).appendTo('#users');

            for (const user of users) {
                const card = $('<div>').addClass('card');
                $('<h3>').text(user.name).appendTo(card);
                $('<p>').text('Email: ' + user.email).appendTo(card);
                $('<p>').text('Телефон: ' + user.phone).appendTo(card);
                $('<p>').text('Город: ' + user.address.city).appendTo(card);
                $('#users').append(card);
            }
        }
    });

});
    
// Шаг 6. Итоговое самостоятельное задание
$('#course-btn').click(function () {
    $('#course-info')
        .text('Дисциплина: Разработка веб и мультимедийных приложений | Группа: ИС-2к-25 | Студент: Григорьев Максим')
        .toggle();
});
