<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;

/**
 * libpq yang dipakai runtime Vercel belum mendukung SNI, sedangkan Neon
 * mewajibkan endpoint id dikirim lewat opsi koneksi. Konektor ini menambahkan
 * opsi tersebut secara otomatis untuk host Neon langsung (bukan pooler).
 */
class NeonPostgresConnector extends PostgresConnector
{
    protected function getDsn(array $config)
    {
        $dsn = parent::getDsn($config);

        $host = $config['host'] ?? '';

        if (str_starts_with($host, 'ep-') && str_ends_with($host, '.neon.tech')) {
            $endpoint = explode('.', $host)[0];

            if (! str_ends_with($endpoint, '-pooler')) {
                $dsn .= ";options='endpoint={$endpoint}'";
            }
        }

        return $dsn;
    }
}
