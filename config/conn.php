<?php
/**
 * Koneksi database dinamis:
 * - Jika environment Vercel/Supabase tersedia, pakai PostgreSQL + adapter otomatis.
 * - Jika tidak, fallback ke MySQL lokal (XAMPP).
 */

$host = getenv('DB_HOST');
$isSupabase = $host && (stripos($host, 'supabase.co') !== false || stripos($host, 'supabase.com') !== false);

try {
    if ($isSupabase) {
        require_once __DIR__ . '/../lib/PgSQLAdapter.php';

        $dbname   = getenv('DB_NAME') ?: 'postgres';
        $user     = getenv('DB_USER') ?: 'postgres';
        $password = getenv('DB_PASS') ?: getenv('DB_PASSWORD') ?: '';
        $sslmode  = getenv('DB_SSLMODE') ?: 'require';

        // Shared pooler/Supavisor (serverless) biasanya pakai port 6543,
        // sedangkan direct connection Supabase pakai 5432.
        $port = getenv('DB_PORT') ?: (stripos($host, 'pooler.supabase.') !== false ? 6543 : 5432);

        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=$sslmode;connect_timeout=10";

        $dbconnect = new PgSQLAdapter($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    } else {
        $dbconnect = new PDO('mysql:host=localhost;dbname=PreludeModule4', "root", "");
        $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
} catch (PDOException $e) {
    $msg   = $e->getMessage();
    $extra = '';

    if (!empty($host) && stripos($host, 'db.') === 0 && stripos($host, '.supabase.co') !== false) {
        $extra = ' Catatan: host db.***.supabase.co hanya IPv6. '
               . 'Gunakan host Supavisor pooler (aws-0-<region>.pooler.supabase.com, port 6543) untuk Vercel/serverless.';
    }

    die('Database connection failed: ' . $msg . $extra);
}
?>
