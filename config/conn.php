<?php
/**
 * Koneksi database dinamis:
 * - Jika environment Vercel/Supabase tersedia, pakai PostgreSQL.
 * - Jika tidak, fallback ke MySQL lokal (XAMPP).
 */

$isSupabase = getenv('DB_HOST') && strpos(getenv('DB_HOST'), 'supabase.co') !== false;

try {
    if ($isSupabase) {
        $host     = getenv('DB_HOST');
        $dbname   = getenv('DB_NAME') ?: 'postgres';
        $user     = getenv('DB_USER') ?: 'postgres';
        $password = getenv('DB_PASS') ?: getenv('DB_PASSWORD') ?: '';
        $port     = getenv('DB_PORT') ?: 5432;

        $dbconnect = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    } else {
        $dbconnect = new PDO('mysql:host=localhost;dbname=PreludeModule4', "root", "");
    }

    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>
