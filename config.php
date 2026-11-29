<?php
return [
    'host' => getenv('PGHOST') ?: '127.0.0.1',
    'port' => (int)(getenv('PGPORT') ?: 5432),
    'database' => getenv('PGDATABASE') ?: 'pg_demo',
    'user' => getenv('PGUSER') ?: 'pgdemo',
    'password' => getenv('PGPASSWORD') ?: 'pgdemo_pass',
];
