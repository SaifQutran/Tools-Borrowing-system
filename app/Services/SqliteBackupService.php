<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class SqliteBackupService
{
    public function create(): string
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'sqlite') {
            throw new RuntimeException('النسخ الاحتياطي متاح عند استخدام قاعدة بيانات SQLite فقط.');
        }

        $sourcePath = $connection->getDatabaseName();
        if ($sourcePath === ':memory:' || !is_file($sourcePath)) {
            throw new RuntimeException('تعذر العثور على ملف قاعدة البيانات SQLite.');
        }

        $desktopPath = $this->desktopPath();
        if (!is_dir($desktopPath)) {
            throw new RuntimeException('مجلد سطح المكتب غير موجود أو لا يمكن الكتابة إليه.');
        }

        $destinationPath = $desktopPath . DIRECTORY_SEPARATOR . 'نسخة احتياطية.sqlite';

        $source = new \SQLite3($sourcePath, SQLITE3_OPEN_READONLY);
        $destination = new \SQLite3($destinationPath, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
        try {
            if (!$source->backup($destination)) {
                throw new RuntimeException('فشل إنشاء نسخة احتياطية من قاعدة البيانات.');
            }
        } finally {
            $source->close();
            $destination->close();
        }

        return $destinationPath;
    }

    private function desktopPath(): string
    {
        $profilePath = getenv('USERPROFILE');
        if ($profilePath) {
            return $profilePath . DIRECTORY_SEPARATOR . 'Desktop';
        }

        return rtrim((string) getenv('HOME'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'Desktop';
    }
}
