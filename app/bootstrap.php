<?php
declare(strict_types=1);

session_start();

const SITE_NAME = 'Служба занятости населения';
const DATA_DIR = __DIR__ . '/../data';

require __DIR__ . '/content.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/storage.php';
require __DIR__ . '/render.php';

ensure_storage();
