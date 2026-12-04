<?php
/**
 * Configuración de la base de datos.
 * Los valores por entorno tienen prioridad; los valores por defecto son los
 * que estaban originalmente dentro del ZIP "API WEB.zip".
 * Recomendación: rotar la contraseña y definir estas variables en el servidor.
 */
return array(
    'host'     => getenv('DB_HOST')     ?: 'bojp7d3fjozselwgiclc-mysql.services.clever-cloud.com',
    'user'     => getenv('DB_USER')     ?: 'uqqduhwebgsszseg',
    'password' => getenv('DB_PASSWORD') ?: 'yZ5eOuMuI5BXHZ3wt4GK',
    'dbname'   => getenv('DB_NAME')     ?: 'bojp7d3fjozselwgiclc',
    'port'     => (int)(getenv('DB_PORT') ?: 3306),
    'charset'  => 'utf8mb4',
);
