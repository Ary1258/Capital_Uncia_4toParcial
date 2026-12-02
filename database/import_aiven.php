<?php

/**
 * Import the local MySQL dump into Aiven (or any remote MySQL 8 server).
 *
 * Usage (PowerShell / CMD):
 *
 *   php database/import_aiven.php ^
 *     --host=mysql-xxxx.aivencloud.com ^
 *     --port=12345 ^
 *     --database=defaultdb ^
 *     --user=avnadmin ^
 *     --password=AVNS_xxxxxxxx ^
 *     --file=database/schema/capital_uncia.sql
 *
 * Optional:
 *   --ca=docker/certs/aiven-ca.pem   Encrypt and verify with the Aiven CA.
 *
 * The dump is executed as one multi-statement batch, then the script prints
 * SHOW TABLES plus a row count per table as proof of the import.
 */

declare(strict_types=1);

$options = getopt('', ['host:', 'port:', 'database:', 'user:', 'password:', 'file:', 'ca::']);

foreach (['host', 'port', 'database', 'user', 'password', 'file'] as $required) {
    if (empty($options[$required])) {
        fwrite(STDERR, "Falta el parámetro --{$required}\n");
        exit(1);
    }
}

$host = (string) $options['host'];
$port = (string) $options['port'];
$database = (string) $options['database'];
$user = (string) $options['user'];
$password = (string) $options['password'];
$file = (string) $options['file'];
$ca = isset($options['ca']) && $options['ca'] !== false ? (string) $options['ca'] : null;

if (! is_file($file)) {
    fwrite(STDERR, "No existe el archivo SQL: {$file}\n");
    exit(1);
}

if (! extension_loaded('pdo_mysql')) {
    fwrite(STDERR, "La extensión pdo_mysql no está habilitada en este PHP.\n");
    exit(1);
}

$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_TIMEOUT => 20,
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
];

if ($ca !== null) {
    if (! is_file($ca)) {
        fwrite(STDERR, "No existe el certificado CA: {$ca}\n");
        exit(1);
    }

    $pdoOptions[PDO::MYSQL_ATTR_SSL_CA] = $ca;
    $pdoOptions[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
}

try {
    echo "Conectando a {$host}:{$port}/{$database} ...\n";

    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        $user,
        $password,
        $pdoOptions
    );

    $sql = file_get_contents($file);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException('El archivo SQL está vacío o no se pudo leer.');
    }

    echo "Importando ".strlen($sql)." bytes desde {$file} ...\n";

    $pdo->exec($sql);

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    echo "Tablas encontradas (".count($tables)."):\n";

    foreach ($tables as $table) {
        $safe = str_replace('`', '``', (string) $table);
        $count = $pdo->query("SELECT COUNT(*) FROM `{$safe}`")->fetchColumn();
        echo " - {$table}: {$count} filas\n";
    }

    echo "\nImportación completada correctamente.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "\nERROR: {$e->getMessage()}\n");
    exit(1);
}
