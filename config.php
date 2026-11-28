<?php
return [
    'uri' => getenv('MONGO_URI') ?: 'mongodb://127.0.0.1:27017',
    'database' => getenv('MONGO_DB') ?: 'mongo_demo',
    'collection' => 'posts',
];
