<?php
/**
 * PDO adapter untuk PostgreSQL yang secara otomatis menerjemahkan
 * query MySQL sederhana agar kompatibel dengan PostgreSQL/Supabase.
 */
class PgSQLAdapter extends PDO
{
    // Daftar nama tabel/kolom yang merupakan reserved word di PostgreSQL.
    // Key = nama asli di MySQL, Value = nama di PostgreSQL.
    private static $reservedMap = [
        'user' => '"users"',
        // Jika di masa depan ada tabel lain yang butuh rename, tambahkan di sini.
    ];

    public function __construct($dsn, $username = null, $password = null, $options = [])
    {
        parent::__construct($dsn, $username, $password, $options);
    }

    #[\ReturnTypeWillChange]
    public function query($sql, $fetchMode = null, ...$args)
    {
        $sql = $this->translate($sql);
        if ($fetchMode === null) {
            return parent::query($sql);
        }
        return parent::query($sql, $fetchMode, ...$args);
    }

    #[\ReturnTypeWillChange]
    public function prepare($sql, $options = [])
    {
        $sql = $this->translate($sql);
        return parent::prepare($sql, $options);
    }

    #[\ReturnTypeWillChange]
    public function exec($sql)
    {
        $sql = $this->translate($sql);
        return parent::exec($sql);
    }

    /**
     * Menerjemahkan query MySQL ke PostgreSQL.
     */
    private function translate($sql)
    {
        if (!is_string($sql)) {
            return $sql;
        }

        // Proteksi string literal ('...') dan identifier backtick (`...`)
        // agar tidak ikut ter-replace.
        $pattern = "/('[^']*')|(`[^`]*`)|(\buser\b)|(\bIFNULL\b)|(\bLIMIT\s+(\d+)\s*,\s*(\d+))/i";

        $sql = preg_replace_callback($pattern, function ($matches) {
            // String literal dalam tanda kutip satu: jangan diubah
            if (!empty($matches[1])) {
                return $matches[1];
            }

            // Identifier backtick: hapus backtick, atau ganti ke nama PostgreSQL jika reserved
            if (!empty($matches[2])) {
                $identifier = trim($matches[2], '`');
                $lower = strtolower($identifier);
                if (isset(self::$reservedMap[$lower])) {
                    return self::$reservedMap[$lower];
                }
                // Hapus backtick untuk identifier non-reserved
                return $identifier;
            }

            // Reserved table name `user` yang belum di-backtick
            if (!empty($matches[3])) {
                return '"users"';
            }

            // IFNULL -> COALESCE
            if (!empty($matches[4])) {
                return 'COALESCE';
            }

            // LIMIT offset,count -> LIMIT count OFFSET offset
            if (!empty($matches[5])) {
                $offset = $matches[6];
                $count  = $matches[7];
                return "LIMIT $count OFFSET $offset";
            }

            return $matches[0];
        }, $sql);

        return $sql;
    }
}
