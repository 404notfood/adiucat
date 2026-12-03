<?php

declare(strict_types=1);

// Déposer temporairement ce fichier à côté de public/index.php.
const BACKUP_TOKEN_HASH = 'f9148e9fba4f9bca67b08b8777f4bd49a75254df9f694febbf782b755948f6bd';

function sqlIdentifier(string $name): string
{
    return '`'.str_replace('`', '``', $name).'`';
}

function dumpDatabase(PDO $pdo, $file): void
{
    $write = static function (string $sql) use ($file): void {
        if (fwrite($file, $sql) !== strlen($sql)) {
            throw new RuntimeException('Écriture incomplète du fichier SQL.');
        }
    };

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_STRINGIFY_FETCHES, true);
    $pdo->exec('SET NAMES utf8mb4');
    $pdo->exec("SET SESSION sql_mode = 'NO_AUTO_VALUE_ON_ZERO', time_zone = '+00:00', sql_quote_show_create = 1");
    $pdo->exec('SET SESSION TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $pdo->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');

    $schema = $pdo->query('SELECT DATABASE()')->fetchColumn();
    $defaults = $pdo->query('SELECT @@character_set_database, @@collation_database')->fetch(PDO::FETCH_NUM);
    $tables = $pdo->query('SHOW FULL TABLES')->fetchAll(PDO::FETCH_NUM);
    $views = [];
    $write("-- Sauvegarde logique MySQL/MariaDB\n-- Base : ".str_replace(["\r", "\n"], ' ', $schema)."\n");
    $write("-- Jeu de caractères : {$defaults[0]} ; collation : {$defaults[1]}\n");
    $write("SET @backup_fk = @@FOREIGN_KEY_CHECKS, @backup_mode = @@SQL_MODE, @backup_zone = @@TIME_ZONE;\n");
    $write("SET @backup_client = @@CHARACTER_SET_CLIENT, @backup_results = @@CHARACTER_SET_RESULTS, @backup_collation = @@COLLATION_CONNECTION;\n");
    $write("SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0, SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO', TIME_ZONE = '+00:00';\n");

    foreach ($tables as [$name, $type]) {
        $table = sqlIdentifier($name);
        if ($type === 'VIEW') {
            $views[] = $table;
            continue;
        }
        if ($type !== 'BASE TABLE') {
            throw new RuntimeException('Type de table non pris en charge : '.$type);
        }

        $create = $pdo->query("SHOW CREATE TABLE $table")->fetch(PDO::FETCH_NUM)[1];
        if (stripos($create, 'WITH SYSTEM VERSIONING') !== false) {
            throw new RuntimeException('Table historisée non prise en charge : '.$name);
        }
        $write("\n$create;\n");
        $names = [];
        $expressions = [];
        $formats = [];

        foreach ($pdo->query("SHOW FULL COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC) as $column) {
            if (preg_match('/\b(?:VIRTUAL|STORED|PERSISTENT) GENERATED\b/i', $column['Extra'])) {
                continue;
            }
            $field = sqlIdentifier($column['Field']);
            $baseType = strtolower(strtok($column['Type'], '( '));
            $names[] = $field;

            if ($baseType === 'bit') {
                $expressions[] = "CAST($field AS UNSIGNED)";
                $formats[] = 'integer';
            } elseif (in_array($baseType, ['geometry', 'point', 'linestring', 'polygon', 'multipoint',
                'multilinestring', 'multipolygon', 'geometrycollection', 'geomcollection'], true)) {
                $expressions[] = "CONCAT(ST_SRID($field), ',', HEX(ST_AsBinary($field)))";
                $formats[] = 'geometry';
            } else {
                $expressions[] = $field;
                $formats[] = preg_match('/binary|blob/i', $baseType) ? 'binary' : 'quoted';
            }
        }

        $columns = implode(', ', $names);
        $select = $expressions ? implode(', ', $expressions) : '1';
        $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, false);
        try {
            $rows = $pdo->query("SELECT $select FROM $table");
            while (($row = $rows->fetch(PDO::FETCH_NUM)) !== false) {
                $values = [];
                foreach ($formats as $index => $format) {
                    $value = $row[$index];
                    if ($value === null) {
                        $values[] = 'NULL';
                    } elseif ($format === 'geometry') {
                        [$srid, $hex] = explode(',', $value, 2);
                        $values[] = "ST_GeomFromWKB(X'$hex', $srid)";
                    } elseif ($format === 'binary') {
                        $values[] = "X'".bin2hex($value)."'";
                    } elseif ($format === 'integer') {
                        $values[] = $value;
                    } else {
                        $values[] = $pdo->quote($value);
                    }
                }
                $write("INSERT INTO $table ($columns) VALUES (".implode(', ', $values).");\n");
            }
            $rows->closeCursor();
        } finally {
            $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
        }
    }

    $writeObject = static function (string $type, string $name, string $field) use ($pdo, $write): void {
        $object = $pdo->query("SHOW CREATE $type ".sqlIdentifier($name))->fetch(PDO::FETCH_ASSOC);
        $definition = $object[$field] ?? null;
        if (!is_string($definition) || $definition === '') {
            throw new RuntimeException("Définition inaccessible : $type $name");
        }
        $mode = $pdo->quote($object['sql_mode']);
        $collation = $pdo->quote($object['collation_connection']);
        $zone = $pdo->quote($object['time_zone'] ?? '+00:00');
        do {
            $delimiter = '$$'.bin2hex(random_bytes(5));
        } while (strpos($definition, $delimiter) !== false);

        $write("\nSET SQL_MODE = $mode, COLLATION_CONNECTION = $collation, TIME_ZONE = $zone;\n");
        $write("DELIMITER $delimiter\n$definition\n$delimiter\nDELIMITER ;\n");
        $write("SET NAMES utf8mb4;\nSET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO', TIME_ZONE = '+00:00';\n");
    };

    foreach (['FUNCTION', 'PROCEDURE'] as $type) {
        $routines = $pdo->query("SHOW $type STATUS WHERE Db = ".$pdo->quote($schema))->fetchAll(PDO::FETCH_ASSOC);
        foreach ($routines as $routine) {
            $writeObject($type, $routine['Name'], 'Create '.ucfirst(strtolower($type)));
        }
    }

    // Les vues provisoires rendent l'ordre des dépendances indépendant des noms.
    foreach ($views as $view) {
        $columns = $pdo->query("SHOW COLUMNS FROM $view")->fetchAll(PDO::FETCH_COLUMN);
        $fields = array_map(static fn (string $name): string => '1 AS '.sqlIdentifier($name), $columns);
        $write("\nCREATE VIEW $view AS SELECT ".implode(', ', $fields).";\n");
    }
    foreach ($views as $view) {
        $object = $pdo->query("SHOW CREATE VIEW $view")->fetch(PDO::FETCH_ASSOC);
        $collation = $pdo->quote($object['collation_connection']);
        $definition = 'CREATE OR REPLACE '.substr($object['Create View'], strlen('CREATE '));
        $write("\nSET COLLATION_CONNECTION = $collation;\n$definition;\nSET NAMES utf8mb4;\n");
    }

    $triggers = $pdo->query('SELECT TRIGGER_NAME FROM information_schema.TRIGGERS'
        .' WHERE TRIGGER_SCHEMA = DATABASE() ORDER BY EVENT_OBJECT_TABLE, ACTION_TIMING, EVENT_MANIPULATION, ACTION_ORDER');
    foreach ($triggers->fetchAll(PDO::FETCH_COLUMN) as $name) {
        $writeObject('TRIGGER', $name, 'SQL Original Statement');
    }
    foreach ($pdo->query('SHOW EVENTS')->fetchAll(PDO::FETCH_ASSOC) as $event) {
        $writeObject('EVENT', $event['Name'], 'Create Event');
    }

    $pdo->exec('COMMIT');
    $write("\nSET FOREIGN_KEY_CHECKS = @backup_fk, SQL_MODE = @backup_mode, TIME_ZONE = @backup_zone;\n");
    $write("SET CHARACTER_SET_CLIENT = @backup_client, CHARACTER_SET_RESULTS = @backup_results, COLLATION_CONNECTION = @backup_collation;\n");
    $write("-- Fin de la sauvegarde\n");
}

function serveDatabaseBackup(): void
{
    ini_set('display_errors', '0');
    header('Cache-Control: no-store');
    header('Referrer-Policy: no-referrer');
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; form-action 'self'; frame-ancestors 'none'");
    header('Content-Type: text/html; charset=UTF-8');

    if (empty($_SERVER['HTTPS']) || strtolower($_SERVER['HTTPS']) === 'off') {
        http_response_code(403);
        echo 'Ouvre cette page en HTTPS.';
        return;
    }

    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        echo <<<'HTML'
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sauvegarde de la base</title>
<h1>Sauvegarde de la base</h1>
<form method="post">
    <label>Code de sauvegarde <input type="password" name="token" autocomplete="off" required></label>
    <button type="submit">Télécharger le SQL</button>
</form>
HTML;
        return;
    }
    if ($method !== 'POST') {
        header('Allow: GET, POST');
        http_response_code(405);
        return;
    }
    $forFtp = ($_POST['mode'] ?? null) === 'ftp';
    $token = $_POST['token'] ?? null;
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $privateDirectory = null;
    if ($forFtp) {
        $privateDirectory = realpath(dirname(__DIR__).'/storage/app');
        if ($documentRoot === false || $privateDirectory === false
            || strpos($privateDirectory.DIRECTORY_SEPARATOR, rtrim($documentRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR) === 0) {
            http_response_code(500);
            echo 'Le dossier storage/app doit exister hors de la racine publique.';
            return;
        }
        $marker = $privateDirectory.'/adiucat-autoriser-sauvegarde.txt';
        $token = is_file($marker) ? trim((string) file_get_contents($marker, false, null, 0, 128)) : null;
    }
    if (!is_string($token) || !hash_equals(BACKUP_TOKEN_HASH, hash('sha256', $token))
        || ($forFtp && !@unlink($marker))) {
        http_response_code(403);
        echo 'Code de sauvegarde incorrect.';
        return;
    }

    $initialBufferLevel = ob_get_level();
    ob_start();
    $file = null;
    $partialPath = null;
    $backupName = 'adiucat-db-'.gmdate('Y-m-d_His').'Z.sql';
    try {
        if (function_exists('set_time_limit')) {
            set_time_limit(0);
        }
        require dirname(__DIR__).'/vendor/autoload.php';
        $app = require dirname(__DIR__).'/bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $connection = $app->make('db')->connection();
        if (!in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            throw new RuntimeException('Connexion MySQL ou MariaDB requise.');
        }

        $file = tmpfile();
        if ($file === false) {
            throw new RuntimeException('Fichier temporaire inaccessible.');
        }
        $temporaryDirectory = realpath(dirname(stream_get_meta_data($file)['uri']));
        if ($temporaryDirectory === false
            || strpos($temporaryDirectory.DIRECTORY_SEPARATOR, rtrim($documentRoot ?: __DIR__, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR) === 0) {
            throw new RuntimeException('Le répertoire temporaire doit être hors de la racine publique.');
        }
        dumpDatabase($connection->getPdo(), $file);
        if (!fflush($file) || !rewind($file)) {
            throw new RuntimeException('Lecture du fichier SQL impossible.');
        }
        $size = fstat($file)['size'];
        if ($forFtp) {
            $backupName = 'adiucat-db-'.gmdate('Y-m-d_His').'Z-'.bin2hex(random_bytes(6)).'.sql';
            $destination = $privateDirectory.'/'.$backupName;
            $partialPath = $destination.'.tmp';
            $oldMask = umask(0077);
            try {
                $output = fopen($partialPath, 'xb');
            } finally {
                umask($oldMask);
            }
            if ($output === false) {
                throw new RuntimeException('Fichier de sauvegarde inaccessible.');
            }
            try {
                $written = stream_copy_to_stream($file, $output);
                $flushed = fflush($output);
            } finally {
                fclose($output);
            }
            if ($written !== $size || !$flushed || !rename($partialPath, $destination)) {
                throw new RuntimeException('Enregistrement FTP incomplet.');
            }
            $partialPath = null;
        }
    } catch (Throwable $exception) {
        error_log('[sauvegarde-db] '.get_class($exception).' ('.$exception->getCode().')');
        http_response_code(500);
        if (is_resource($file)) {
            fclose($file);
        }
    } finally {
        if ($partialPath !== null && is_file($partialPath)) {
            unlink($partialPath);
        }
        while (ob_get_level() > $initialBufferLevel) {
            ob_end_clean();
        }
    }

    if (!is_resource($file)) {
        echo 'La sauvegarde a échoué. Vérifie les droits MySQL et les journaux PHP de l’hébergement.';
        return;
    }

    if ($forFtp) {
        fclose($file);
        header('Content-Type: text/plain; charset=UTF-8');
        echo "Sauvegarde disponible par FTP dans storage/app/$backupName\n";
        return;
    }

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="'.$backupName.'"');
    header('Content-Length: '.(string) $size);
    fpassthru($file);
    fclose($file);
}

if (PHP_SAPI !== 'cli') {
    serveDatabaseBackup();
}
