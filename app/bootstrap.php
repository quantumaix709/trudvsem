<?php
declare(strict_types=1);

const SITE_NAME = 'Служба занятости населения';
const DATA_DIR = __DIR__ . '/../data';

if (!is_dir(DATA_DIR . '/sessions')) {
    mkdir(DATA_DIR . '/sessions', 0775, true);
}
session_save_path(DATA_DIR . '/sessions');
session_start();

require __DIR__ . '/content.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/storage.php';
require __DIR__ . '/render.php';

ensure_storage();
