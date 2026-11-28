<?php
declare(strict_types=1);
return [
    'host' => getenv('COURSE_DB_HOST') ?: '127.0.0.1',
    'name' => getenv('COURSE_DB_NAME') ?: 'course_management',
    'user' => getenv('COURSE_DB_USER') ?: 'root',
    'pass' => getenv('COURSE_DB_PASS') ?: '',
];