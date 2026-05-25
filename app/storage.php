<?php
declare(strict_types=1);

function ensure_storage(): void
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }

    $usersFile = DATA_DIR . '/users.json';
    if (!file_exists($usersFile)) {
        $users = [
            [
                'id' => 1,
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'name' => 'Администратор сайта',
                'role' => 'admin',
            ],
            [
                'id' => 2,
                'username' => 'employee',
                'password' => password_hash('employee123', PASSWORD_DEFAULT),
                'name' => 'Сотрудник службы занятости',
                'role' => 'employee',
            ],
            [
                'id' => 3,
                'username' => 'user',
                'password' => password_hash('user123', PASSWORD_DEFAULT),
                'name' => 'Соискатель',
                'role' => 'user',
            ],
        ];
        write_json($usersFile, $users);
    }

    foreach (['messages.json', 'registrations.json'] as $file) {
        $path = DATA_DIR . '/' . $file;
        if (!file_exists($path)) {
            write_json($path, []);
        }
    }
}

function read_json(string $path): array
{
    if (!file_exists($path)) {
        return [];
    }
    $content = file_get_contents($path);
    $data = json_decode($content ?: '[]', true);
    return is_array($data) ? $data : [];
}

function write_json(string $path, array $data): void
{
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function users(): array
{
    return read_json(DATA_DIR . '/users.json');
}

function find_user(string $username): ?array
{
    foreach (users() as $user) {
        if (mb_strtolower($user['username']) === mb_strtolower($username)) {
            return $user;
        }
    }
    return null;
}

function login_user(string $username, string $password): bool
{
    $user = find_user($username);
    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }
    unset($user['password']);
    $_SESSION['user'] = $user;
    return true;
}

function logout_user(): void
{
    unset($_SESSION['user']);
}

function create_user(string $username, string $password, string $name, string $role): bool
{
    if (find_user($username)) {
        return false;
    }

    $users = users();
    $users[] = [
        'id' => count($users) + 1,
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'name' => $name,
        'role' => $role,
    ];
    write_json(DATA_DIR . '/users.json', $users);
    return true;
}

function save_message(array $message): void
{
    $path = DATA_DIR . '/messages.json';
    $messages = read_json($path);
    $message['id'] = count($messages) + 1;
    $message['created_at'] = date('Y-m-d H:i');
    $messages[] = $message;
    write_json($path, $messages);
}

function save_registration(array $registration): void
{
    $path = DATA_DIR . '/registrations.json';
    $items = read_json($path);
    $registration['id'] = count($items) + 1;
    $registration['created_at'] = date('Y-m-d H:i');
    $items[] = $registration;
    write_json($path, $items);
}
