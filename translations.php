<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$translations = [
    "hello" => [
        "uz" => "Salom",
        "en" => "Hello",
        "ru" => "Привет",
        "tj" => "Салом"
    ],
    "goodbye" => [
        "uz" => "Xayr",
        "en" => "Goodbye",
        "ru" => "Пока",
        "tj" => "Хайр"
    ],
    "thank_you" => [
        "uz" => "Rahmat",
        "en" => "Thank you",
        "ru" => "Спасибо",
        "tj" => "Ташаккур"
    ],
    "please" => [
        "uz" => "Iltimos",
        "en" => "Please",
        "ru" => "Пожалуйста",
        "tj" => "Илтимос"
    ],
    "yes" => [
        "uz" => "Ha",
        "en" => "Yes",
        "ru" => "Да",
        "tj" => "Бале"
    ],
    "no" => [
        "uz" => "Yöq",
        "en" => "No",
        "ru" => "Нет",
        "tj" => "Не"
    ],
    "how_are_you" => [
        "uz" => "Qalaysiz?",
        "en" => "How are you?",
        "ru" => "Как дела?",
        "tj" => "Чӣ хелӣ?"
    ],
    "good_morning" => [
        "uz" => "Xayrli tong",
        "en" => "Good morning",
        "ru" => "Доброе утро",
        "tj" => "Субҳи хайр"
    ],
    "good_night" => [
        "uz" => "Xayrli tun",
        "en" => "Good night",
        "ru" => "Спокойной ночи",
        "tj" => "Шаби хуш"
    ],
    "welcome" => [
        "uz" => "Xuş kelibsiz",
        "en" => "Welcome",
        "ru" => "Добро пожаловать",
        "tj" => "Хуш омадед"
    ],
    "sorry" => [
        "uz" => "Keçirasiz",
        "en" => "Sorry",
        "ru" => "Извините",
        "tj" => "Бубахшед"
    ],
    "excuse_me" => [
        "uz" => "Keçirasiz",
        "en" => "Excuse me",
        "ru" => "Простите",
        "tj" => "Маъзур бошед"
    ],
    "what_is_your_name" => [
        "uz" => "Ismingiz nima?",
        "en" => "What is your name?",
        "ru" => "Как вас зовут?",
        "tj" => "Номи шумо чист?"
    ],
    "my_name_is" => [
        "uz" => "Mening ismim...",
        "en" => "My name is...",
        "ru" => "Меня зовут...",
        "tj" => "Номи ман ..."
    ],
    "nice_to_meet_you" => [
        "uz" => "Tanişganimdan xursandman",
        "en" => "Nice to meet you",
        "ru" => "Приятно познакомиться",
        "tj" => "Шодам аз шиносоӣ"
    ],
    "i_love_you" => [
        "uz" => "Men seni sevaman",
        "en" => "I love you",
        "ru" => "Я тебя люблю",
        "tj" => "Ман туро дӯст медорам"
    ],
    "help" => [
        "uz" => "Yordam bering",
        "en" => "Help",
        "ru" => "Помогите",
        "tj" => "Кумак кунед"
    ],
    "stop" => [
        "uz" => "Töxta",
        "en" => "Stop",
        "ru" => "Стоп",
        "tj" => "Ист"
    ],
    "wait" => [
        "uz" => "Kut",
        "en" => "Wait",
        "ru" => "Подожди",
        "tj" => "Интизор шав"
    ],
    "where_is" => [
        "uz" => "Qayerda?",
        "en" => "Where is...?",
        "ru" => "Где...?",
        "tj" => "Дар куҷост?"
    ],
    "bathroom" => [
        "uz" => "Hammom",
        "en" => "Bathroom",
        "ru" => "Ванная",
        "tj" => "Ҳаммом"
    ],
    "food" => [
        "uz" => "Oziq-ovqat",
        "en" => "Food",
        "ru" => "Еда",
        "tj" => "Хӯрок"
    ],
    "water" => [
        "uz" => "Suv",
        "en" => "Water",
        "ru" => "Вода",
        "tj" => "Об"
    ],
    "money" => [
        "uz" => "Pul",
        "en" => "Money",
        "ru" => "Деньги",
        "tj" => "Пул"
    ],
    "friend" => [
        "uz" => "Döst",
        "en" => "Friend",
        "ru" => "Друг",
        "tj" => "Дӯст"
    ],
    "family" => [
        "uz" => "Oila",
        "en" => "Family",
        "ru" => "Семья",
        "tj" => "Оила"
    ],
    "school" => [
        "uz" => "Maktab",
        "en" => "School",
        "ru" => "Школа",
        "tj" => "Мактаб"
    ],
    "teacher" => [
        "uz" => "Öqituvçi",
        "en" => "Teacher",
        "ru" => "Учитель",
        "tj" => "Муаллим"
    ],
    "student" => [
        "uz" => "Öquvçi",
        "en" => "Student",
        "ru" => "Ученик",
        "tj" => "Шогирд"
    ],
    "book" => [
        "uz" => "Kitob",
        "en" => "Book",
        "ru" => "Книга",
        "tj" => "Китоб"
    ],
    "pen" => [
        "uz" => "Ruçka",
        "en" => "Pen",
        "ru" => "Ручка",
        "tj" => "Қалам"
    ],
    "computer" => [
        "uz" => "Kompyuter",
        "en" => "Computer",
        "ru" => "Компьютер",
        "tj" => "Компютер"
    ],
    "phone" => [
        "uz" => "Telefon",
        "en" => "Phone",
        "ru" => "Телефон",
        "tj" => "Телефон"
    ],
    "city" => [
        "uz" => "Şahar",
        "en" => "City",
        "ru" => "Город",
        "tj" => "Шаҳр"
    ],
    "country" => [
        "uz" => "Mamlakat",
        "en" => "Country",
        "ru" => "Страна",
        "tj" => "Кишвар"
    ],
    "home" => [
        "uz" => "Uy",
        "en" => "Home",
        "ru" => "Дом",
        "tj" => "Хона"
    ],
    "car" => [
        "uz" => "Maşina",
        "en" => "Car",
        "ru" => "Машина",
        "tj" => "Мошин"
    ],
    "bus" => [
        "uz" => "Avtobus",
        "en" => "Bus",
        "ru" => "Автобус",
        "tj" => "Автобус"
    ],
    "train" => [
        "uz" => "Poyezd",
        "en" => "Train",
        "ru" => "Поезд",
        "tj" => "Қатор"
    ],
    "airplane" => [
        "uz" => "Samolyot",
        "en" => "Airplane",
        "ru" => "Самолёт",
        "tj" => "Ҳавопаймо"
    ],
    "hospital" => [
        "uz" => "Kasalxona",
        "en" => "Hospital",
        "ru" => "Больница",
        "tj" => "Беморхона"
    ],
    "doctor" => [
        "uz" => "Şifokor",
        "en" => "Doctor",
        "ru" => "Доктор",
        "tj" => "Табиб"
    ],
    "nurse" => [
        "uz" => "Hamşira",
        "en" => "Nurse",
        "ru" => "Медсестра",
        "tj" => "Парастор"
    ],
    "market" => [
        "uz" => "Bozor",
        "en" => "Market",
        "ru" => "Рынок",
        "tj" => "Бозор"
    ],
    "restaurant" => [
        "uz" => "Restoran",
        "en" => "Restaurant",
        "ru" => "Ресторан",
        "tj" => "Ресторан"
    ],
    "hotel" => [
        "uz" => "Mehmonxona",
        "en" => "Hotel",
        "ru" => "Отель",
        "tj" => "Меҳмонхона"
    ],
    "job" => [
        "uz" => "Iş",
        "en" => "Job",
        "ru" => "Работа",
        "tj" => "Кор"
    ],
    "language" => [
        "uz" => "Til",
        "en" => "Language",
        "ru" => "Язык",
        "tj" => "Забон"
    ],
    "computer_science" => [
        "uz" => "Kompyuter ilmi",
        "en" => "Computer science",
        "ru" => "Информатика",
        "tj" => "Илми компютер"
    ],
    "teacher_room" => [
        "uz" => "Öqituvçilar xonasi",
        "en" => "Teacher's room",
        "ru" => "Учительская",
        "tj" => "Ҳуҷраи муаллим"
    ],
    "student_card" => [
        "uz" => "Talaba guvohnomasi",
        "en" => "Student card",
        "ru" => "Студенческий билет",
        "tj" => "Гувоҳномаи донишҷӯӣ"
    ],
    "window" => [
        "uz" => "Deraza",
        "en" => "Window",
        "ru" => "Окно",
        "tj" => "Тиреза"
    ],
    "door" => [
        "uz" => "Eşik",
        "en" => "Door",
        "ru" => "Дверь",
        "tj" => "Дара"
    ],
    "sun" => [
        "uz" => "Quyoş",
        "en" => "Sun",
        "ru" => "Солнце",
        "tj" => "Офтоб"
    ],
    "moon" => [
        "uz" => "Oy",
        "en" => "Moon",
        "ru" => "Луна",
        "tj" => "Моҳ"
    ],
    "star" => [
        "uz" => "Yulduz",
        "en" => "Star",
        "ru" => "Звезда",
        "tj" => "Ситора"
    ],
    "sky" => [
        "uz" => "Osmondan",
        "en" => "Sky",
        "ru" => "Небо",
        "tj" => "Осмон"
    ],
    "earth" => [
        "uz" => "Yer",
        "en" => "Earth",
        "ru" => "Земля",
        "tj" => "Замин"
    ],
    "fire" => [
        "uz" => "Olov",
        "en" => "Fire",
        "ru" => "Огонь",
        "tj" => "Оташ"
    ],
    "air" => [
        "uz" => "Havo",
        "en" => "Air",
        "ru" => "Воздух",
        "tj" => "Ҳаво"
    ],
    "love" => [
        "uz" => "Sevgi",
        "en" => "Love",
        "ru" => "Любовь",
        "tj" => "Ишқ"
    ]
];

function respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, [
        'success' => false,
        'message' => 'Only POST requests are allowed.'
    ]);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data) || !isset($data['lang1'], $data['lang2'])) {
    respond(400, [
        'success' => false,
        'message' => 'Invalid request. Please provide all parameters.'
    ]);
}

$lang1 = $data['lang1'];
$lang2 = $data['lang2'];
$supported = array_keys(reset($translations));

if (!is_string($lang1) || !is_string($lang2)
    || !in_array($lang1, $supported, true) || !in_array($lang2, $supported, true)) {
    respond(400, [
        'success' => false,
        'message' => 'Invalid language codes provided.'
    ]);
}

$result = [];
foreach ($translations as $value) {
    if (isset($value[$lang1], $value[$lang2])) {
        $result[] = [$lang1 => $value[$lang1], $lang2 => $value[$lang2]];
    }
}

respond(200, [
    'success' => true,
    'message' => 'Translations retrieved successfully',
    'data' => $result
]);
