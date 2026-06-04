<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Europe/Moscow');

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function text_len(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function clean_input(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

function icon_svg(string $name): string
{
    $icons = [
        'phone' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>',
        'clock' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'map' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3 6 6.6 1-4.8 4.6 1.1 6.5L12 17l-5.9 3.1 1.1-6.5L2.4 9 9 8l3-6Z"/></svg>',
        'shield' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-5"/></svg>',
        'wrench' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18v3h3l6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-3-3 2.5-2.5Z"/></svg>',
        'wallet' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7a3 3 0 0 1 3-3h13a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a3 3 0 0 1-3-3V7Z"/><path d="M18 12h3v4h-3a2 2 0 0 1 0-4Z"/></svg>',
        'car' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13h18l-2-5a3 3 0 0 0-2.8-2H7.8A3 3 0 0 0 5 8l-2 5Z"/><path d="M5 13v5M19 13v5M7 18h.1M17 18h.1"/><path d="M6 18h12"/></svg>',
        'check' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg>',
        'route' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="19" r="3"/><circle cx="18" cy="5" r="3"/><path d="M6 16V8a3 3 0 0 1 3-3h6"/></svg>',
        'send' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4 20-7Z"/><path d="M22 2 11 13"/></svg>',
        'menu' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>',
    ];

    return $icons[$name] ?? $icons['check'];
}

$business = [
    'name' => 'Газель сервис',
    'rating' => '5,0',
    'ratingValue' => '5.0',
    'ratingCount' => 109,
    'reviewCount' => 92,
    'phoneDisplay' => '+7 (964) 781-59-79',
    'phoneHref' => '+79647815979',
    'address' => 'ул. Энергетиков, 12, стр. 5, микрорайон Северный, Домодедово',
    'floor' => '1 этаж',
    'hoursShort' => 'ежедневно 10:00-22:00',
    'mapsUrl' => 'https://yandex.ru/maps/?text=' . rawurlencode('Газель сервис Домодедово улица Энергетиков 12 стр. 5'),
];

$days = [
    'Понедельник' => '10:00-22:00',
    'Вторник' => '10:00-22:00',
    'Среда' => '10:00-22:00',
    'Четверг' => '10:00-22:00',
    'Пятница' => '10:00-22:00',
    'Суббота' => '10:00-22:00',
    'Воскресенье' => '10:00-22:00',
];

$priceItems = [
    [
        'title' => 'Комплект фильтров для ТО ГАЗель',
        'price' => '4 630 ₽',
        'note' => 'Оригинальные фильтры для ГАЗель Бизнес и ГАЗель Next с Cummins ISF 2.8.',
    ],
    [
        'title' => 'Замена сцепления',
        'price' => '7 780 ₽',
        'note' => 'ГАЗель Бизнес и ГАЗель Next с двигателями 4216, 405, Cummins ISF 2.8.',
    ],
    [
        'title' => 'Замена шкворней ГАЗель Бизнес',
        'price' => '12 860 ₽',
        'note' => 'Ремонт шкворней по позиции из карточки сервиса.',
    ],
    [
        'title' => 'Ремонт КПП 5 ст. С/О из 2 частей',
        'price' => '13 200 ₽',
        'note' => 'Снятие, установка, разборка, сборка, дефектовка и мойка деталей КПП.',
    ],
];

$serviceGroups = [
    'ТО и расходники' => [
        'Базовое сервисное обслуживание',
        'Полное сервисное обслуживание',
        'Замена масла в грузовых авто',
        'Комплекты фильтров для ТО',
    ],
    'КПП, сцепление, мост' => [
        'Ремонт КПП',
        'Ремонт сцепления',
        'Ремонт моста',
        'Ремонт карданных валов',
        'Ремонт гидроусилителя руля',
    ],
    'Двигатель и топливная система' => [
        'Ремонт двигателя',
        'Замена ГРМ',
        'Ремонт топливной системы',
        'Ремонт форсунок',
        'Чистка форсунок',
        'Дизельный автосервис',
    ],
    'Ходовая, рулевое, тормоза' => [
        'Ремонт ходовой части',
        'Ремонт тормозной системы',
        'Ремонт рулевых реек',
        'Ремонт амортизаторов',
        'Проточка тормозных дисков',
    ],
    'Электрика и оборудование' => [
        'Компьютерная диагностика автомобиля',
        'Ремонт автоэлектрики',
        'Ремонт стартеров',
        'Ремонт генераторов',
        'Установка дополнительного оборудования',
        'Русификация автомобилей',
    ],
    'Кузовные и выездные работы' => [
        'Сварочные работы',
        'Ремонт выхлопной системы',
        'Ремонт прицепов',
        'Выездная диагностика автомобиля',
        'Выездной сервис',
        'Ремонт коммерческого транспорта',
    ],
];

$symptoms = [
    [
        'key' => 'clutch',
        'title' => 'Плохо включаются передачи или пропадает сцепление',
        'lead' => 'Чаще всего смотрят сцепление, вилку, КПП и сопутствующие узлы.',
        'services' => ['Замена сцепления', 'Ремонт КПП', 'Диагностика трансмиссии'],
    ],
    [
        'key' => 'chassis',
        'title' => 'Стук, люфт, вибрация, проблемы с подвеской',
        'lead' => 'Подходит диагностика ходовой, шкворней, рулевых тяг, амортизаторов и кардана.',
        'services' => ['Замена шкворней', 'Ремонт ходовой', 'Ремонт карданных валов'],
    ],
    [
        'key' => 'brakes',
        'title' => 'Тормоза, ступица, подшипники, колодки',
        'lead' => 'По отзывам сервис выручал с колодками, ступичными подшипниками и срочным осмотром.',
        'services' => ['Ремонт тормозной системы', 'Ступичные подшипники', 'Проточка дисков'],
    ],
    [
        'key' => 'engine',
        'title' => 'Масло, фильтры, двигатель, топливная система',
        'lead' => 'Для планового ТО и ремонта двигателя можно уточнить наличие расходников при звонке.',
        'services' => ['Замена масла', 'Комплект фильтров', 'Ремонт двигателя', 'Чистка форсунок'],
    ],
    [
        'key' => 'electric',
        'title' => 'Электрика, генератор, стартер, ошибки',
        'lead' => 'В карточке указаны компьютерная диагностика, автоэлектрика, стартеры и генераторы.',
        'services' => ['Компьютерная диагностика', 'Ремонт автоэлектрики', 'Ремонт генераторов'],
    ],
];

$proofItems = [
    [
        'icon' => 'star',
        'title' => '5,0 по 109 оценкам',
        'text' => 'В карточке Яндекс.Карт указаны 92 отзыва. Это главный быстрый сигнал доверия для первого обращения.',
    ],
    [
        'icon' => 'wrench',
        'title' => 'Профиль на ГАЗель и коммерческий транспорт',
        'text' => 'В услугах заявлены грузовой сервис, ремонт коммерческого транспорта, ГАЗель Бизнес и ГАЗель Next.',
    ],
    [
        'icon' => 'clock',
        'title' => 'Каждый день до 22:00',
        'text' => 'Удобно для рабочих машин: можно согласовать визит после рейса или между заказами.',
    ],
    [
        'icon' => 'shield',
        'title' => 'Гарантия указана в карточке',
        'text' => 'Условия по конкретной работе лучше уточнить до ремонта, особенно для КПП, моста и двигателя.',
    ],
];

$process = [
    'Созвон: называете модель, симптом и насколько срочно нужна машина.',
    'Осмотр и диагностика: мастер уточняет причину и список работ.',
    'Согласование: понятная стоимость до старта по известным работам и дефектовка по сложным узлам.',
    'Ремонт и рекомендации: после работ подскажут, что проверить в ближайшее время.',
];

$reviews = [
    [
        'author' => 'Илья Жданов',
        'date' => '4 марта 2025',
        'text' => 'Были проездом, в пути сломалась Газель. Ребята быстро все отремонтировали, провели осмотр и дали рекомендации.',
    ],
    [
        'author' => 'Сергей Потапов',
        'date' => '30 сентября 2025',
        'text' => 'Почти полностью пропало сцепление. Мастер вошел в ситуацию, и спустя три часа я уехал с новым сцеплением.',
    ],
    [
        'author' => 'Владимир Владимир',
        'date' => '22 марта',
        'text' => 'Отличные мастера, разбираются во всем, лишнего не предлагают, все по факту.',
    ],
    [
        'author' => 'Кирилл Ф.',
        'date' => '28 марта',
        'text' => 'Созвонился по ремонту, экстренно среагировали и приняли в работу. Все рассказали о поломке и последствиях.',
    ],
    [
        'author' => 'Алексей',
        'date' => '23 августа 2024',
        'text' => 'Ремонтировали Газель Next: заменили ступичный подшипник и датчик ABS. Сделали быстро и качественно.',
    ],
    [
        'author' => 'Любовь К.',
        'date' => '27 мая 2024',
        'text' => 'Произвели ремонт КПП и полное ТО. Все понравилось, буду обращаться теперь к ним.',
    ],
];

$features = [
    'Предварительная запись',
    'Оплата картой и наличными',
    'Парковка',
    'Туалет',
    'Можно с животными',
    'Доступный вход и помещение для инвалидной коляски',
];

$carBrands = ['ГАЗель Бизнес', 'ГАЗель Next', 'Ford', 'FIAT', 'Peugeot', 'отечественные и грузовые авто'];

$imageHighlights = [
    [
        'image' => 'assets/images/gearbox-clutch.png',
        'alt' => 'Ремонт сцепления и КПП коммерческого автомобиля в сервисе',
        'label' => 'КПП / сцепление',
        'title' => 'Сложные узлы разбирают через дефектовку, а не по догадкам',
        'text' => 'Для КПП, сцепления и моста важно сначала понять причину, согласовать запчасти и только потом запускать ремонт.',
    ],
    [
        'image' => 'assets/images/undercarriage-diagnostics.png',
        'alt' => 'Диагностика ходовой части коммерческого автомобиля на подъемнике',
        'label' => 'Ходовая / тормоза',
        'title' => 'Рабочую машину смотрят по узлам: ходовая, тормоза, кардан, рулевое',
        'text' => 'Так водитель быстрее понимает, что критично сейчас, а что можно запланировать после рейса.',
    ],
];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$form = [
    'name' => '',
    'phone' => '',
    'vehicle' => '',
    'problem' => '',
    'time' => '',
];
$errors = [];
$sent = isset($_GET['sent']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'name' => clean_input('name'),
        'phone' => clean_input('phone'),
        'vehicle' => clean_input('vehicle'),
        'problem' => clean_input('problem'),
        'time' => clean_input('time'),
    ];

    $token = (string) ($_POST['csrf'] ?? '');
    $honeypot = clean_input('website');

    if (!hash_equals((string) $_SESSION['csrf'], $token)) {
        $errors['form'] = 'Сессия формы устарела. Обновите страницу и отправьте заявку еще раз.';
    }

    if ($form['name'] !== '' && text_len($form['name']) > 80) {
        $errors['name'] = 'Имя слишком длинное.';
    }

    if ($form['phone'] === '' || !preg_match('/^[0-9+\-\s()]{7,24}$/u', $form['phone'])) {
        $errors['phone'] = 'Укажите телефон, чтобы мастер мог перезвонить.';
    }

    if ($form['problem'] === '' || text_len($form['problem']) < 8) {
        $errors['problem'] = 'Коротко опишите, что случилось с машиной.';
    }

    if (!$errors) {
        if ($honeypot === '') {
            $leadDir = __DIR__ . DIRECTORY_SEPARATOR . 'leads';
            if (!is_dir($leadDir)) {
                @mkdir($leadDir, 0755, true);
            }

            $leadFile = $leadDir . DIRECTORY_SEPARATOR . 'leads.csv';
            $isNewFile = !file_exists($leadFile);
            $handle = @fopen($leadFile, 'ab');

            if ($handle) {
                if ($isNewFile) {
                    fwrite($handle, "\xEF\xBB\xBF");
                    fputcsv($handle, ['created_at', 'name', 'phone', 'vehicle', 'problem', 'time', 'ip'], ';');
                }

                fputcsv($handle, [
                    date('Y-m-d H:i:s'),
                    $form['name'],
                    $form['phone'],
                    $form['vehicle'],
                    $form['problem'],
                    $form['time'],
                    (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
                ], ';');
                fclose($handle);
            }

            $leadEmail = getenv('LEADS_TO') ?: '';
            if (filter_var($leadEmail, FILTER_VALIDATE_EMAIL)) {
                $message = "Новая заявка с лендинга Газель сервис\n\n"
                    . "Имя: {$form['name']}\n"
                    . "Телефон: {$form['phone']}\n"
                    . "Авто: {$form['vehicle']}\n"
                    . "Проблема: {$form['problem']}\n"
                    . "Когда удобно: {$form['time']}\n";
                @mail($leadEmail, 'Новая заявка: Газель сервис', $message, "Content-Type: text/plain; charset=UTF-8\r\n");
            }
        }

        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        header('Location: ' . strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?') . '?sent=1#booking');
        exit;
    }
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
$path = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?') ?: '/';
$origin = $scheme . '://' . $host;
$siteBasePath = ($path !== '/' && str_ends_with($path, '/')) ? rtrim($path, '/') : '';
$canonical = $scheme . '://' . $host . $path;
$assetVersion = (string) max(
    filemtime(__DIR__ . '/assets/styles.css') ?: time(),
    filemtime(__DIR__ . '/assets/app.js') ?: time()
);

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['name'],
    'url' => $canonical,
    'telephone' => $business['phoneDisplay'],
    'priceRange' => '₽₽',
    'image' => $origin . $siteBasePath . '/assets/images/garage-hero.png',
    'description' => 'Автосервис в Домодедово для ремонта и обслуживания ГАЗель Бизнес, ГАЗель Next и коммерческого транспорта.',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'улица Энергетиков, 12, стр. 5',
        'addressLocality' => 'Домодедово',
        'addressRegion' => 'Московская область',
        'addressCountry' => 'RU',
    ],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $business['ratingValue'],
        'ratingCount' => $business['ratingCount'],
        'reviewCount' => $business['reviewCount'],
        'bestRating' => '5',
    ],
    'openingHoursSpecification' => array_map(static function (string $day): array {
        return [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $day,
            'opens' => '10:00',
            'closes' => '22:00',
        ];
    }, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']),
    'paymentAccepted' => ['Cash', 'Credit Card'],
    'areaServed' => 'Домодедово, Московская область',
    'hasMap' => $business['mapsUrl'],
    'hasOfferCatalog' => [
        '@type' => 'OfferCatalog',
        'name' => 'Услуги автосервиса',
        'itemListElement' => array_map(static function (array $item): array {
            return [
                '@type' => 'Offer',
                'name' => $item['title'],
                'description' => $item['note'],
                'priceCurrency' => 'RUB',
                'price' => preg_replace('/\D+/', '', $item['price']),
            ];
        }, $priceItems),
    ],
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Газель сервис Домодедово - ремонт ГАЗель Бизнес и Next</title>
    <meta name="description" content="Газель сервис в Домодедово: ремонт ГАЗель Бизнес и Next, КПП, сцепление, ходовая, тормоза, электрика, ТО. Рейтинг 5,0, 109 оценок. Ежедневно 10:00-22:00.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Газель сервис - ремонт ГАЗелей в Домодедово">
    <meta property="og:description" content="Понятные услуги, цены на популярные работы, отзывы и быстрая запись по телефону.">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:locale" content="ru_RU">
    <meta name="theme-color" content="#0b0f14">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css?v=<?= e($assetVersion) ?>">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержанию</a>

<header class="site-header" data-header>
    <div class="container header-inner">
        <a class="brand" href="#top" aria-label="Газель сервис">
            <span class="brand-mark">ГС</span>
            <span>
                <strong><?= e($business['name']) ?></strong>
                <small>Домодедово, Северный</small>
            </span>
        </a>

        <button class="menu-button" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Открыть меню" data-menu-button>
            <?= icon_svg('menu') ?>
            <span>Меню</span>
        </button>

        <nav class="site-nav" id="site-nav" data-site-nav aria-label="Основная навигация">
            <a href="#prices">Цены</a>
            <a href="#services">Услуги</a>
            <a href="#reviews">Отзывы</a>
            <a href="#contacts">Контакты</a>
        </nav>

        <a class="header-call" href="tel:<?= e($business['phoneHref']) ?>">
            <?= icon_svg('phone') ?>
            <span><?= e($business['phoneDisplay']) ?></span>
        </a>
    </div>
</header>

<main id="main">
    <section class="hero section" id="top">
        <picture class="hero-photo" aria-hidden="true">
            <img src="assets/images/garage-hero.png" alt="" fetchpriority="high">
        </picture>
        <div class="hero-shade" aria-hidden="true"></div>

        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <p class="eyebrow">Индустриальный сервис для ГАЗелей</p>
                <h1>Ремонт ГАЗелей в Домодедово</h1>
                <p class="hero-lead">ГАЗель Бизнес, ГАЗель Next и рабочие машины: ТО, сцепление, КПП, ходовая, тормоза, электрика и дизельные узлы. Сначала фиксируем симптом, потом согласуем работу и стоимость.</p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="tel:<?= e($business['phoneHref']) ?>">
                        <?= icon_svg('phone') ?>
                        Позвонить мастеру
                    </a>
                    <a class="btn btn-secondary" href="#booking">
                        <?= icon_svg('send') ?>
                        Оставить заявку
                    </a>
                </div>

                <dl class="hero-facts" aria-label="Ключевые факты">
                    <div>
                        <dt><?= e($business['rating']) ?></dt>
                        <dd>рейтинг на Яндекс.Картах</dd>
                    </div>
                    <div>
                        <dt><?= e((string) $business['ratingCount']) ?></dt>
                        <dd>оценок</dd>
                    </div>
                    <div>
                        <dt><?= e((string) $business['reviewCount']) ?></dt>
                        <dd>отзыва</dd>
                    </div>
                </dl>
            </div>

            <aside class="hero-panel reveal" aria-label="Быстрая информация">
                <div class="panel-tag">Бокс открыт ежедневно</div>
                <div class="status-card">
                    <div class="status-line">
                        <span class="status-dot"></span>
                        <strong><?= e($business['hoursShort']) ?></strong>
                    </div>
                    <p>Перед выездом лучше позвонить: свободный бокс и актуальность цен зависят от загрузки.</p>
                </div>

                <div class="info-list">
                    <div>
                        <?= icon_svg('map') ?>
                        <span><?= e($business['address']) ?>, <?= e($business['floor']) ?></span>
                    </div>
                    <div>
                        <?= icon_svg('wallet') ?>
                        <span>Оплата картой и наличными, парковка на месте</span>
                    </div>
                    <div>
                        <?= icon_svg('shield') ?>
                        <span>Гарантия указана в карточке сервиса</span>
                    </div>
                </div>

                <a class="map-link" href="<?= e($business['mapsUrl']) ?>" target="_blank" rel="noopener">
                    <?= icon_svg('route') ?>
                    Построить маршрут
                </a>
            </aside>
        </div>

        <div class="container hero-rail" aria-label="Основные направления ремонта">
            <span>КПП</span>
            <span>Сцепление</span>
            <span>Ходовая</span>
            <span>Тормоза</span>
            <span>Электрика</span>
            <span>ТО</span>
        </div>
    </section>

    <section class="section compact">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Сначала по симптомам</p>
                <h2>Найдите свой случай без разбора длинного списка услуг</h2>
                <p>Так проще понять, с чем обращаться по телефону и какие работы могут понадобиться.</p>
            </div>

            <div class="symptom-layout" data-symptoms>
                <div class="symptom-tabs" role="tablist" aria-label="Симптомы автомобиля">
                    <?php foreach ($symptoms as $index => $symptom): ?>
                        <button
                            class="symptom-tab<?= $index === 0 ? ' is-active' : '' ?>"
                            type="button"
                            role="tab"
                            aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                            aria-controls="symptom-<?= e($symptom['key']) ?>"
                            data-symptom-tab="<?= e($symptom['key']) ?>"
                        >
                            <?= e($symptom['title']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="symptom-panels">
                    <?php foreach ($symptoms as $index => $symptom): ?>
                        <article
                            class="symptom-panel<?= $index === 0 ? ' is-active' : '' ?>"
                            id="symptom-<?= e($symptom['key']) ?>"
                            role="tabpanel"
                            data-symptom-panel="<?= e($symptom['key']) ?>"
                            <?= $index === 0 ? '' : 'hidden' ?>
                        >
                            <h3><?= e($symptom['title']) ?></h3>
                            <p><?= e($symptom['lead']) ?></p>
                            <ul class="pill-list">
                                <?php foreach ($symptom['services'] as $service): ?>
                                    <li><?= e($service) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a class="inline-cta" href="#booking">Описать проблему в заявке</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section photo-proof-section" aria-label="Как сервис подходит к ремонту">
        <div class="container">
            <div class="section-heading split">
                <div>
                    <p class="eyebrow">Цеховой подход</p>
                    <h2>Ремонт показывается через узлы, сроки и согласование, а не через красивые обещания</h2>
                </div>
                <p>Для рабочей машины главный риск - потерять время и деньги на лишние замены. Поэтому страница ведет от симптома к осмотру, цене и записи.</p>
            </div>

            <div class="photo-proof-grid">
                <?php foreach ($imageHighlights as $item): ?>
                    <article class="photo-proof-card">
                        <img src="<?= e($item['image']) ?>" alt="<?= e($item['alt']) ?>" loading="lazy">
                        <div>
                            <span><?= e($item['label']) ?></span>
                            <h3><?= e($item['title']) ?></h3>
                            <p><?= e($item['text']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section muted" id="prices">
        <div class="container">
            <div class="section-heading split">
                <div>
                    <p class="eyebrow">Ориентиры по стоимости</p>
                    <h2>Цены на популярные позиции из карточки сервиса</h2>
                </div>
                <p>Итоговая сумма по сложным работам зависит от дефектовки и запчастей. Уточняйте актуальность цены перед визитом.</p>
            </div>

            <div class="price-grid">
                <?php foreach ($priceItems as $item): ?>
                    <article class="price-card">
                        <h3><?= e($item['title']) ?></h3>
                        <strong><?= e($item['price']) ?></strong>
                        <p><?= e($item['note']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="trust">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Что закрывает главные сомнения</p>
                <h2>Почему водители обращаются сюда, когда машина нужна в работе</h2>
            </div>

            <div class="proof-grid">
                <?php foreach ($proofItems as $item): ?>
                    <article class="proof-card">
                        <span class="icon-box"><?= icon_svg($item['icon']) ?></span>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section muted" id="services">
        <div class="container">
            <div class="section-heading split">
                <div>
                    <p class="eyebrow">Услуги</p>
                    <h2>Работы сгруппированы по узлам, а не свалены в один список</h2>
                </div>
                <p>В карточке указаны ГАЗель Бизнес, ГАЗель Next, Ford, FIAT, Peugeot, отечественные и грузовые автомобили.</p>
            </div>

            <div class="service-grid">
                <?php foreach ($serviceGroups as $groupTitle => $items): ?>
                    <article class="service-card">
                        <h3><?= e($groupTitle) ?></h3>
                        <ul>
                            <?php foreach ($items as $service): ?>
                                <li><?= icon_svg('check') ?> <span><?= e($service) ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="brand-strip" aria-label="Марки автомобилей">
                <?php foreach ($carBrands as $brand): ?>
                    <span><?= e($brand) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container process-grid">
            <div class="section-heading left">
                <p class="eyebrow">Порядок обращения</p>
                <h2>Как снизить риск переплаты и потери времени</h2>
                <p>Для дорогих узлов лучше заранее проговорить дефектовку, список запчастей и гарантию по конкретной работе.</p>
            </div>

            <ol class="process-list">
                <?php foreach ($process as $index => $step): ?>
                    <li>
                        <span><?= e((string) ($index + 1)) ?></span>
                        <p><?= e($step) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="section muted" id="reviews">
        <div class="container">
            <div class="section-heading split">
                <div>
                    <p class="eyebrow">Отзывы клиентов</p>
                    <h2>В отзывах чаще всего отмечают скорость, понятные объяснения и адекватные цены</h2>
                </div>
                <div class="rating-badge">
                    <?= icon_svg('star') ?>
                    <span><?= e($business['rating']) ?> / 5, <?= e((string) $business['ratingCount']) ?> оценок</span>
                </div>
            </div>

            <div class="review-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card">
                        <p>«<?= e($review['text']) ?>»</p>
                        <footer>
                            <strong><?= e($review['author']) ?></strong>
                            <span><?= e($review['date']) ?></span>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="booking">
        <div class="container booking-grid">
            <div class="booking-copy">
                <p class="eyebrow">Запись</p>
                <h2>Опишите проблему, чтобы мастер понял срочность до вашего приезда</h2>
                <p>Самый быстрый способ попасть в работу - позвонить. Форма подойдет, если удобно оставить номер и кратко описать неисправность.</p>

                <div class="callout">
                    <?= icon_svg('phone') ?>
                    <div>
                        <strong><?= e($business['phoneDisplay']) ?></strong>
                        <span><?= e($business['hoursShort']) ?></span>
                    </div>
                </div>
            </div>

            <form class="lead-form" method="post" action="#booking" novalidate>
                <?php if ($sent): ?>
                    <div class="form-success" role="status">
                        Заявка сохранена. Для срочного ремонта лучше сразу позвонить мастеру по номеру <?= e($business['phoneDisplay']) ?>.
                    </div>
                <?php endif; ?>

                <?php if (isset($errors['form'])): ?>
                    <div class="form-error" role="alert"><?= e($errors['form']) ?></div>
                <?php endif; ?>

                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <label class="hp-field" aria-hidden="true">
                    Сайт
                    <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                </label>

                <div class="field">
                    <label for="name">Имя</label>
                    <input id="name" name="name" type="text" autocomplete="name" value="<?= e($form['name']) ?>" placeholder="Например, Сергей">
                    <?php if (isset($errors['name'])): ?><small><?= e($errors['name']) ?></small><?php endif; ?>
                </div>

                <div class="field">
                    <label for="phone">Телефон для связи</label>
                    <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required value="<?= e($form['phone']) ?>" placeholder="+7 ___ ___-__-__" aria-describedby="phone-help">
                    <small id="phone-help"><?= isset($errors['phone']) ? e($errors['phone']) : 'Нужен для обратного звонка и согласования времени.' ?></small>
                </div>

                <div class="field">
                    <label for="vehicle">Автомобиль</label>
                    <input id="vehicle" name="vehicle" type="text" autocomplete="off" value="<?= e($form['vehicle']) ?>" placeholder="ГАЗель Next, Бизнес, Ford, FIAT">
                </div>

                <div class="field">
                    <label for="problem">Что случилось</label>
                    <textarea id="problem" name="problem" required rows="4" placeholder="Например: пропадает сцепление, нужно заменить шкворни, гудит КПП"><?= e($form['problem']) ?></textarea>
                    <?php if (isset($errors['problem'])): ?><small><?= e($errors['problem']) ?></small><?php endif; ?>
                </div>

                <div class="field">
                    <label for="time">Когда удобно подъехать</label>
                    <input id="time" name="time" type="text" autocomplete="off" value="<?= e($form['time']) ?>" placeholder="Сегодня после 18:00 или завтра утром">
                </div>

                <button class="btn btn-primary form-submit" type="submit">
                    <?= icon_svg('send') ?>
                    Отправить заявку
                </button>

                <p class="form-note">Нажимая кнопку, вы передаете контакты для связи по ремонту автомобиля.</p>
            </form>
        </div>
    </section>

    <section class="section muted" id="contacts">
        <div class="container contact-grid">
            <div>
                <p class="eyebrow">Контакты</p>
                <h2><?= e($business['name']) ?></h2>
                <div class="contact-list">
                    <a href="tel:<?= e($business['phoneHref']) ?>"><?= icon_svg('phone') ?> <?= e($business['phoneDisplay']) ?></a>
                    <a href="<?= e($business['mapsUrl']) ?>" target="_blank" rel="noopener"><?= icon_svg('map') ?> <?= e($business['address']) ?></a>
                    <span><?= icon_svg('clock') ?> <?= e($business['hoursShort']) ?></span>
                </div>
            </div>

            <div class="hours-card">
                <h3>Режим работы</h3>
                <dl>
                    <?php foreach ($days as $day => $hours): ?>
                        <div>
                            <dt><?= e($day) ?></dt>
                            <dd><?= e($hours) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>

            <div class="features-card">
                <h3>На месте</h3>
                <ul>
                    <?php foreach ($features as $feature): ?>
                        <li><?= icon_svg('check') ?> <span><?= e($feature) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <section class="section faq-section">
        <div class="container faq-grid">
            <div class="section-heading left">
                <p class="eyebrow">Частые вопросы</p>
                <h2>Коротко о том, что обычно важно перед записью</h2>
            </div>

            <div class="faq-list">
                <details>
                    <summary>Можно ли приехать без записи?</summary>
                    <p>В карточке указана предварительная запись. По отзывам клиентов сервис иногда принимал срочные случаи, но перед выездом лучше позвонить и уточнить загрузку.</p>
                </details>
                <details>
                    <summary>Работаете ли с ГАЗель Next и Cummins ISF 2.8?</summary>
                    <p>Да, в карточке есть работы для ГАЗель Бизнес и ГАЗель Next, включая позиции с двигателем Cummins ISF 2.8.</p>
                </details>
                <details>
                    <summary>Есть ли запчасти и расходники?</summary>
                    <p>В отзывах клиенты отмечают наличие расходников и запчастей. Конкретную деталь лучше уточнить по телефону до приезда.</p>
                </details>
                <details>
                    <summary>Какие способы оплаты доступны?</summary>
                    <p>В карточке указаны оплата картой и наличными.</p>
                </details>
                <details>
                    <summary>Что уточнить по сложному ремонту КПП, моста или двигателя?</summary>
                    <p>Спросите порядок дефектовки, какие запчасти планируются, что входит в цену и какие условия гарантии будут по конкретной работе.</p>
                </details>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© <?= e(date('Y')) ?> <?= e($business['name']) ?>. Данные страницы собраны по информации карточки Яндекс.Карт.</p>
        <a href="#top">Наверх</a>
    </div>
</footer>

<div class="mobile-bar" aria-label="Быстрые действия">
    <a href="tel:<?= e($business['phoneHref']) ?>"><?= icon_svg('phone') ?><span>Звонок</span></a>
    <a href="#booking"><?= icon_svg('send') ?><span>Заявка</span></a>
    <a href="<?= e($business['mapsUrl']) ?>" target="_blank" rel="noopener"><?= icon_svg('route') ?><span>Карта</span></a>
</div>

<script src="assets/app.js?v=<?= e($assetVersion) ?>" defer></script>
</body>
</html>
