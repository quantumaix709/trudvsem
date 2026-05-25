<?php
declare(strict_types=1);

function render_page(string $page): void
{
    $titles = [
        'home' => 'Главная',
        'vacancies' => 'Вакансии',
        'applicants' => 'Соискателям',
        'employers' => 'Работодателям',
        'news' => 'Новости',
        'articles' => 'Полезные материалы',
        'programs' => 'Программы поддержки',
        'contacts' => 'Контакты',
        'search' => 'Поиск',
        'login' => 'Вход',
        'register' => 'Регистрация',
        'dashboard' => 'Личный кабинет',
        'sitemap' => 'Карта сайта',
        '404' => 'Страница не найдена',
    ];

    $title = $titles[$page] ?? SITE_NAME;
    include __DIR__ . '/views/layout/header.php';

    match ($page) {
        'home' => view_home(),
        'vacancies' => view_listing('vacancies', 'Актуальные вакансии', 'Подборка открытых предложений от работодателей города.'),
        'applicants' => view_applicants(),
        'employers' => view_listing('employers', 'Работодателям', 'Инструкции и сервисы для организаций, которым нужен подбор персонала.'),
        'news' => view_listing('news', 'Новости службы занятости', 'События, мероприятия и объявления для граждан и работодателей.'),
        'articles' => view_listing('articles', 'Полезные материалы', 'Практические статьи о поиске работы, навыках и трудоустройстве.'),
        'programs' => view_listing('programs', 'Программы поддержки', 'Меры содействия занятости, обучение и временные рабочие места.'),
        'contacts' => view_contacts(),
        'search' => view_search(),
        'login' => view_login(),
        'register' => view_register(),
        'dashboard' => view_dashboard(),
        'sitemap' => view_sitemap(),
        '404' => view_404(),
        default => view_404(),
    };

    include __DIR__ . '/views/layout/footer.php';
}

function render_detail(string $section, string $slug): void
{
    $item = find_content_item($section, $slug);
    if (!$item) {
        http_response_code(404);
        render_page('404');
        return;
    }

    $title = $item['title'];
    include __DIR__ . '/views/layout/header.php';
    ?>
    <main class="page narrow">
        <a class="back-link" href="<?= e(url('/' . $section)) ?>">Назад к разделу</a>
        <article class="detail">
            <p class="eyebrow"><?= e($item['category']) ?> · <?= e(date('d.m.Y', strtotime($item['date']))) ?></p>
            <h1><?= e($item['title']) ?></h1>
            <p class="lead"><?= e($item['summary']) ?></p>
            <p><?= e($item['body']) ?></p>
        </article>
    </main>
    <?php
    include __DIR__ . '/views/layout/footer.php';
}

function view_home(): void
{
    $data = content_data();
    ?>
    <main>
        <section class="hero">
            <div class="hero__content">
                <p class="eyebrow">Городской портал занятости</p>
                <h1>Служба занятости населения</h1>
                <p>Вакансии, консультации, программы обучения и сервисы для соискателей и работодателей в одном информационном ресурсе.</p>
                <div class="hero__actions">
                    <a class="button" href="<?= e(url('/vacancies')) ?>">Найти вакансию</a>
                    <a class="button button--secondary" href="<?= e(url('/contacts')) ?>">Получить консультацию</a>
                </div>
            </div>
            <div class="hero__panel">
                <strong><?= count($data['vacancies']) ?></strong>
                <span>актуальных вакансий</span>
                <strong>5</strong>
                <span>программ поддержки</span>
            </div>
        </section>

        <section class="band">
            <div class="section-head">
                <h2>Основные сервисы</h2>
                <p>Быстрый доступ к востребованным разделам сайта.</p>
            </div>
            <div class="service-grid">
                <a class="service-card" href="<?= e(url('/applicants')) ?>"><span>01</span><strong>Соискателям</strong><p>Резюме, собеседования, обучение и регистрация обращения.</p></a>
                <a class="service-card" href="<?= e(url('/employers')) ?>"><span>02</span><strong>Работодателям</strong><p>Размещение вакансий, подбор кандидатов и меры поддержки.</p></a>
                <a class="service-card" href="<?= e(url('/programs')) ?>"><span>03</span><strong>Программы</strong><p>Переобучение, временная занятость и помощь самозанятости.</p></a>
                <a class="service-card" href="<?= e(url('/search')) ?>"><span>04</span><strong>Поиск</strong><p>Поиск по вакансиям, новостям, статьям и программам.</p></a>
            </div>
        </section>

        <section class="band muted">
            <div class="section-head">
                <h2>Последние новости</h2>
                <a href="<?= e(url('/news')) ?>">Все новости</a>
            </div>
            <div class="cards">
                <?php foreach (array_slice($data['news'], 0, 3) as $item): ?>
                    <?= card('news', $item) ?>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <?php
}

function view_listing(string $section, string $heading, string $lead): void
{
    $items = content_data()[$section] ?? [];
    ?>
    <main class="page">
        <section class="page-title">
            <p class="eyebrow"><?= e(SITE_NAME) ?></p>
            <h1><?= e($heading) ?></h1>
            <p><?= e($lead) ?></p>
        </section>
        <section class="cards">
            <?php foreach ($items as $item): ?>
                <?= card($section, $item) ?>
            <?php endforeach; ?>
        </section>
    </main>
    <?php
}

function view_applicants(): void
{
    if (is_post()) {
        save_registration([
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'direction' => trim($_POST['direction'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ]);
        flash('Заявка сохранена. Сотрудник службы занятости свяжется с вами.');
        redirect('/applicants');
    }
    ?>
    <main class="page">
        <section class="page-title">
            <p class="eyebrow">Сервис для граждан</p>
            <h1>Соискателям</h1>
            <p>Помощь в поиске работы, подготовке резюме, переобучении и выборе подходящей программы поддержки.</p>
        </section>
        <section class="split">
            <div>
                <h2>Что можно получить</h2>
                <ul class="check-list">
                    <li>консультацию по поиску работы;</li>
                    <li>подбор вакансий по опыту и графику;</li>
                    <li>помощь с резюме и собеседованием;</li>
                    <li>направление на обучение или временную занятость;</li>
                    <li>информацию о правах при трудоустройстве.</li>
                </ul>
            </div>
            <form class="form" method="post">
                <h2>Заявка соискателя</h2>
                <?= flash_block() ?>
                <label>ФИО<input name="name" required></label>
                <label>Email<input type="email" name="email" required></label>
                <label>Интересующее направление<input name="direction" placeholder="Например, бухгалтерия или ИТ"></label>
                <label>Комментарий<textarea name="message" rows="4"></textarea></label>
                <button class="button" type="submit">Отправить заявку</button>
            </form>
        </section>
    </main>
    <?php
}

function view_contacts(): void
{
    if (is_post()) {
        save_message([
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'topic' => trim($_POST['topic'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ]);
        flash('Сообщение отправлено и сохранено в системе.');
        redirect('/contacts');
    }
    ?>
    <main class="page">
        <section class="page-title">
            <p class="eyebrow">Обратная связь</p>
            <h1>Контакты</h1>
            <p>Свяжитесь со специалистами службы занятости для консультации по вакансиям, программам и размещению сведений.</p>
        </section>
        <section class="split">
            <div class="contact-box">
                <h2>Прием граждан</h2>
                <p><strong>Адрес:</strong> г. Москва, ул. Трудовая, 15</p>
                <p><strong>Телефон:</strong> +7 (495) 000-00-00</p>
                <p><strong>Email:</strong> info@employment.local</p>
                <p><strong>График:</strong> пн-пт, 09:00-18:00</p>
            </div>
            <form class="form" method="post">
                <h2>Написать сообщение</h2>
                <?= flash_block() ?>
                <label>Имя<input name="name" required></label>
                <label>Email<input type="email" name="email" required></label>
                <label>Тема<input name="topic" required></label>
                <label>Сообщение<textarea name="message" rows="5" required></textarea></label>
                <button class="button" type="submit">Отправить</button>
            </form>
        </section>
    </main>
    <?php
}

function view_search(): void
{
    $query = trim($_GET['q'] ?? '');
    $results = [];
    if ($query !== '') {
        foreach (content_data() as $section => $items) {
            foreach ($items as $item) {
                $haystack = mb_strtolower($item['title'] . ' ' . $item['summary'] . ' ' . $item['body'] . ' ' . $item['category']);
                if (str_contains($haystack, mb_strtolower($query))) {
                    $results[] = ['section' => $section, 'item' => $item];
                }
            }
        }
    }
    ?>
    <main class="page">
        <section class="page-title">
            <p class="eyebrow">Навигация по контенту</p>
            <h1>Поиск по сайту</h1>
            <p>Введите профессию, программу, тему статьи или ключевое слово.</p>
        </section>
        <form class="search-form" method="get">
            <input name="q" value="<?= e($query) ?>" placeholder="Например, резюме, обучение, бухгалтер">
            <button class="button" type="submit">Найти</button>
        </form>
        <?php if ($query !== ''): ?>
            <section class="cards">
                <?php foreach ($results as $result): ?>
                    <?= card($result['section'], $result['item']) ?>
                <?php endforeach; ?>
                <?php if (!$results): ?>
                    <p class="empty">По запросу ничего не найдено.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <?php
}

function view_login(): void
{
    if (is_post()) {
        if (login_user(trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) {
            redirect('/dashboard');
        }
        flash('Неверный логин или пароль.', 'error');
        redirect('/login');
    }
    ?>
    <main class="page narrow">
        <section class="page-title">
            <p class="eyebrow">Учетные записи</p>
            <h1>Вход на сайт</h1>
            <p>Используйте тестовые учетные записи администратора, сотрудника или пользователя. Новый пользователь может создать учетную запись самостоятельно.</p>
        </section>
        <form class="form" method="post">
            <?= flash_block() ?>
            <label>Логин<input name="username" required></label>
            <label>Пароль<input type="password" name="password" required></label>
            <button class="button" type="submit">Войти</button>
            <a href="<?= e(url('/register')) ?>">Зарегистрироваться</a>
        </form>
    </main>
    <?php
}

function view_register(): void
{
    if (is_post()) {
        $created = create_user(trim($_POST['username'] ?? ''), $_POST['password'] ?? '', trim($_POST['name'] ?? ''), 'user');
        if ($created) {
            login_user(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');
            redirect('/dashboard');
        }
        flash('Пользователь с таким логином уже существует.', 'error');
        redirect('/register');
    }
    ?>
    <main class="page narrow">
        <section class="page-title">
            <p class="eyebrow">Самостоятельная регистрация</p>
            <h1>Создать учетную запись</h1>
            <p>После регистрации пользователь получает роль соискателя и доступ к личному кабинету.</p>
        </section>
        <form class="form" method="post">
            <?= flash_block() ?>
            <label>ФИО<input name="name" required></label>
            <label>Логин<input name="username" required></label>
            <label>Пароль<input type="password" name="password" required minlength="6"></label>
            <button class="button" type="submit">Зарегистрироваться</button>
        </form>
    </main>
    <?php
}

function view_dashboard(): void
{
    require_login();
    $user = current_user();

    if (is_post() && in_array($user['role'], ['admin', 'employee'], true)) {
        $role = $_POST['role'] ?? 'user';
        if (!in_array($role, ['admin', 'employee', 'user'], true)) {
            $role = 'user';
        }
        $created = create_user(trim($_POST['username'] ?? ''), $_POST['password'] ?? '', trim($_POST['name'] ?? ''), $role);
        flash($created ? 'Пользователь создан.' : 'Пользователь с таким логином уже существует.', $created ? 'success' : 'error');
        redirect('/dashboard');
    }

    $messages = read_json(DATA_DIR . '/messages.json');
    $registrations = read_json(DATA_DIR . '/registrations.json');
    ?>
    <main class="page">
        <section class="page-title">
            <p class="eyebrow">Личный кабинет</p>
            <h1><?= e($user['name']) ?></h1>
            <p>Роль: <?= e(role_label($user['role'])) ?></p>
        </section>
        <?= flash_block() ?>
        <section class="dashboard-grid">
            <div class="panel">
                <h2>Доступные действия</h2>
                <ul class="check-list">
                    <li>просмотр информационных разделов;</li>
                    <li>поиск по материалам сайта;</li>
                    <?php if (in_array($user['role'], ['admin', 'employee'], true)): ?>
                        <li>просмотр заявок и сообщений;</li>
                        <li>создание пользователей через форму сотрудника.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php if (in_array($user['role'], ['admin', 'employee'], true)): ?>
                <form class="form" method="post">
                    <h2>Создать пользователя</h2>
                    <label>ФИО<input name="name" required></label>
                    <label>Логин<input name="username" required></label>
                    <label>Пароль<input name="password" required minlength="6"></label>
                    <label>Роль<select name="role"><option value="user">Пользователь</option><option value="employee">Сотрудник</option><option value="admin">Администратор</option></select></label>
                    <button class="button" type="submit">Создать</button>
                </form>
            <?php endif; ?>
        </section>

        <?php if (in_array($user['role'], ['admin', 'employee'], true)): ?>
            <section class="band">
                <div class="section-head"><h2>Сообщения</h2><span><?= count($messages) ?></span></div>
                <?= table_block($messages, ['created_at' => 'Дата', 'name' => 'Имя', 'email' => 'Email', 'topic' => 'Тема', 'message' => 'Сообщение']) ?>
            </section>
            <section class="band muted">
                <div class="section-head"><h2>Заявки соискателей</h2><span><?= count($registrations) ?></span></div>
                <?= table_block($registrations, ['created_at' => 'Дата', 'name' => 'ФИО', 'email' => 'Email', 'direction' => 'Направление', 'message' => 'Комментарий']) ?>
            </section>
        <?php endif; ?>
    </main>
    <?php
}

function view_sitemap(): void
{
    ?>
    <main class="page narrow">
        <section class="page-title">
            <p class="eyebrow">Структура сайта</p>
            <h1>Карта сайта</h1>
            <p>Отдельная техническая страница со ссылками на основные разделы и материалы.</p>
        </section>
        <ul class="sitemap">
            <?php foreach (site_sections() as $section): ?>
                <li><a href="<?= e(url($section['path'])) ?>"><?= e($section['title']) ?></a></li>
            <?php endforeach; ?>
            <li><a href="<?= e(url('/search')) ?>">Поиск</a></li>
            <li><a href="<?= e(url('/login')) ?>">Вход</a></li>
            <li><a href="<?= e(url('/register')) ?>">Регистрация</a></li>
            <li><a href="<?= e(url('/404')) ?>">Страница 404</a></li>
        </ul>
    </main>
    <?php
}

function view_404(): void
{
    ?>
    <main class="page narrow">
        <section class="not-found">
            <p class="eyebrow">Ошибка 404</p>
            <h1>Страница не найдена</h1>
            <p>Запрошенный адрес отсутствует. Перейдите на главную страницу, карту сайта или воспользуйтесь поиском.</p>
            <div class="hero__actions">
                <a class="button" href="<?= e(url('/')) ?>">На главную</a>
                <a class="button button--secondary" href="<?= e(url('/sitemap')) ?>">Карта сайта</a>
            </div>
        </section>
    </main>
    <?php
}

function card(string $section, array $item): string
{
    ob_start();
    ?>
    <article class="card">
        <p class="eyebrow"><?= e($item['category']) ?> · <?= e(date('d.m.Y', strtotime($item['date']))) ?></p>
        <h2><?= e($item['title']) ?></h2>
        <p><?= e($item['summary']) ?></p>
        <a href="<?= e(url('/' . $section . '/' . $item['slug'])) ?>">Подробнее</a>
    </article>
    <?php
    return (string) ob_get_clean();
}

function flash_block(): string
{
    $flash = flash();
    if (!$flash) {
        return '';
    }
    return '<div class="flash flash--' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
}

function role_label(string $role): string
{
    return ['admin' => 'Администратор', 'employee' => 'Сотрудник', 'user' => 'Пользователь'][$role] ?? $role;
}

function table_block(array $rows, array $columns): string
{
    if (!$rows) {
        return '<p class="empty">Данных пока нет.</p>';
    }
    ob_start();
    ?>
    <div class="table-wrap">
        <table>
            <thead><tr><?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr><?php foreach ($columns as $key => $label): ?><td><?= e((string) ($row[$key] ?? '')) ?></td><?php endforeach; ?></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    return (string) ob_get_clean();
}
