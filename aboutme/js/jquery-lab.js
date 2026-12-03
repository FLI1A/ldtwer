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
        url: 'https://jsonplaceholder.org/users',
        method: 'GET',

        success: function (users) {
            $('#users').empty();
            $('<p>').text('Всего пользователей: ' + users.length).appendTo('#users');

            for (const user of users) {
                const card = $('<div>').addClass('card');
                $('<h3>').text(user.firstname + ' ' + user.lastname).appendTo(card);
                $('<p>').text('Email: ' + user.email).appendTo(card);
                $('<p>').text('Телефон: ' + user.phone).appendTo(card);
                $('<p>').text('Город: ' + user.address.city).appendTo(card);
                $('#users').append(card);
            }
        },

        error: function () {
            $('#users').text('Ошибка загрузки');
        }
    });

});

// Шаг 6. Итоговое самостоятельное задание
$('#course-btn').click(function () {
    $('#course-info')
        .text('Дисциплина: Разработка веб и мультимедийных приложений | Группа: ИС-2к-25 | Студент: Григорьев Максим')
        .toggle();
});