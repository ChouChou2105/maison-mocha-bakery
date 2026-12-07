<?php
/**
 * Maison Mocha - sao chep QL_CakeShop tu MongoDB Atlas ve localhost.
 * Dat file nay o thu muc goc Laravel, cung cap voi artisan, composer.json, backend/.
 * KHONG chua mat khau, KHONG in URI ket noi.
 */
declare(strict_types=1);

ini_set('memory_limit', '512M');
set_time_limit(0);

$project = __DIR__;
$vendor = $project . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (!is_file($vendor) || !is_file($project . DIRECTORY_SEPARATOR . 'artisan')) {
    fwrite(STDERR, "LOI: Hay giai nen 2 file nay vao dung thu muc goc Laravel (noi co file artisan va folder vendor).\n");
    exit(1);
}
require_once $vendor;

if (!class_exists(\MongoDB\Client::class) || !extension_loaded('mongodb')) {
    fwrite(STDERR, "LOI: PHP chua san sang thu vien MongoDB. Kiem tra PHP/Composer cua du an.\n");
    exit(1);
}

function getEnvValue(string $path, string $key): ?string
{
    if (!is_file($path)) {
        return null;
    }
    $content = file_get_contents($path);
    if ($content === false) {
        return null;
    }
    if (!preg_match('/^\s*' . preg_quote($key, '/') . '\s*=\s*(.*)$/m', $content, $m)) {
        return null;
    }
    $value = trim($m[1]);
    if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
        $value = substr($value, 1, -1);
    }
    return trim($value);
}

function hideCredentials(string $message): string
{
    // Khong hien user/password neu ngoai le co chua URI.
    return preg_replace('~mongodb(?:\+srv)?://[^\s@]+@~i', 'mongodb://[HIDDEN]@', $message) ?? 'Connection error';
}

$sourceFiles = [
    $project . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . '.env',
    $project . DIRECTORY_SEPARATOR . 'Hướng dẫn chạy.txt',
    $project . DIRECTORY_SEPARATOR . '.env',
];
$atlasUri = null;
foreach ($sourceFiles as $file) {
    $candidate = getEnvValue($file, 'MONGODB_URI');
    if ($candidate !== null && str_starts_with(strtolower($candidate), 'mongodb+srv://')
        && !str_contains($candidate, 'TEN_CLUSTER')
        && !str_contains($candidate, 'TEN_USER')) {
        $atlasUri = $candidate;
        break;
    }
}
if ($atlasUri === null) {
    fwrite(STDERR, "LOI: Khong tim thay MONGODB_URI Atlas hop le trong backend/.env hoac Huong dan chay.txt.\n");
    fwrite(STDERR, "Hay dat thong tin Atlas DUOC CAP QUYEN vao backend/.env. Khong gui mat khau len chat.\n");
    exit(1);
}

$dbName = 'QL_CakeShop';
$localUri = 'mongodb://127.0.0.1:27017';

echo "=== MAISON MOCHA: SAO CHEP DATABASE VE MAY ===\n";
echo "Nguon : MongoDB Atlas (khong hien tai khoan)\n";
echo "Dich  : MongoDB tren may - 127.0.0.1:27017 / {$dbName}\n";
echo "Chuong trinh se sao chep cac collection, co the gom du lieu tai khoan/don hang.\n";
echo "Chi tiep tuc neu ban DUOC PHEP su dung du lieu cua du an goc.\n";
echo "Nhap DONGY de bat dau: ";
$confirm = trim((string) fgets(STDIN));
if ($confirm !== 'DONGY') {
    echo "Da huy; khong thay doi du lieu.\n";
    exit(0);
}

try {
    $local = new \MongoDB\Client($localUri);
    $localDb = $local->selectDatabase($dbName);
    $local->listDatabases(); // Test local truoc khi doc Atlas.
    $existing = iterator_to_array($localDb->listCollections(), false);
    if (count($existing) > 0) {
        throw new \RuntimeException("MongoDB local da co collection trong {$dbName}. De an toan, khong ghi de. Hay kiem tra bang Compass truoc.");
    }
    echo "[1/4] MongoDB local: OK\n";

    $remote = new \MongoDB\Client($atlasUri);
    $remoteDb = $remote->selectDatabase($dbName);
    $infos = iterator_to_array($remoteDb->listCollections(['filter' => ['type' => 'collection']]), false);
    if (count($infos) === 0) {
        throw new \RuntimeException("Atlas khong co collection trong {$dbName}, hoac tai khoan khong co quyen xem.");
    }
    echo "[2/4] Atlas: tim thay " . count($infos) . " collection.\n";

    $overall = 0;
    foreach ($infos as $info) {
        $name = $info->getName();
        $src = $remoteDb->selectCollection($name);
        $dst = $localDb->selectCollection($name);
        $localDb->createCollection($name);
        $batch = [];
        $written = 0;
        foreach ($src->find([], ['batchSize' => 100]) as $doc) {
            $batch[] = $doc;
            if (count($batch) >= 100) {
                $dst->insertMany($batch, ['ordered' => true]);
                $written += count($batch);
                $batch = [];
            }
        }
        if ($batch !== []) {
            $dst->insertMany($batch, ['ordered' => true]);
            $written += count($batch);
        }
        $verified = $dst->countDocuments();
        if ($verified !== $written) {
            throw new \RuntimeException("Khong khop so luong du lieu collection: {$name}.");
        }
        // Sao chep index thong dung, bo qua _id_ da tao san.
        try {
            foreach ($src->listIndexes() as $idx) {
                if ($idx->getName() === '_id_') {
                    continue;
                }
                $options = ['name' => $idx->getName()];
                foreach (['unique', 'sparse', 'expireAfterSeconds', 'partialFilterExpression', 'collation', 'hidden', 'wildcardProjection'] as $key) {
                    if (isset($idx[$key])) {
                        $options[$key] = $idx[$key];
                    }
                }
                $dst->createIndex($idx->getKey(), $options);
            }
        } catch (\Throwable $indexError) {
            echo "  Chu y: chua sao chep duoc mot so index cua {$name}; documents van duoc sao chep.\n";
        }
        echo "  - {$name}: {$written} ban ghi\n";
        $overall += $written;
    }
    if ($overall < 1) {
        throw new \RuntimeException("Atlas khong co ban ghi nao. Dung lai, khong doi .env.");
    }
    echo "[3/4] Da sao chep {$overall} ban ghi.\n";

    // Backup .env co chua mat khau ben ngoai project, de tranh bi commit len Git.
    $home = getenv('USERPROFILE') ?: getenv('HOME') ?: $project;
    $secureDir = rtrim($home, '/\\') . DIRECTORY_SEPARATOR . 'MaisonMocha_env_backups';
    if (!is_dir($secureDir) && !mkdir($secureDir, 0700, true) && !is_dir($secureDir)) {
        throw new \RuntimeException('Khong tao duoc thu muc backup .env; du lieu da copy nhung can doi URI thu cong.');
    }
    $stamp = date('Ymd-His');
    $paths = [
        'laravel' => $project . DIRECTORY_SEPARATOR . '.env',
        'backend' => $project . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . '.env',
    ];
    foreach ($paths as $label => $path) {
        if (!is_file($path)) {
            echo "  Chu y: khong co {$label}/.env, bo qua.\n";
            continue;
        }
        $original = file_get_contents($path);
        if ($original === false) {
            throw new \RuntimeException("Khong doc duoc file .env: {$label}");
        }
        $backup = $secureDir . DIRECTORY_SEPARATOR . $label . '-env-' . $stamp . '.txt';
        if (file_put_contents($backup, $original, LOCK_EX) === false) {
            throw new \RuntimeException("Khong sao luu duoc .env: {$label}");
        }
        $updated = $original;
        foreach (['MONGODB_URI' => $localUri, 'MONGODB_DATABASE' => $dbName, 'DB_CONNECTION' => 'mongodb'] as $key => $value) {
            if (preg_match('/^' . preg_quote($key, '/') . '\s*=/m', $updated)) {
                $updated = preg_replace('/^' . preg_quote($key, '/') . '\s*=.*$/m', $key . '=' . $value, $updated);
            } else {
                $updated = rtrim($updated, "\r\n") . "\n" . $key . '=' . $value . "\n";
            }
        }
        if (file_put_contents($path, $updated, LOCK_EX) === false) {
            throw new \RuntimeException("Khong ghi duoc .env: {$label}");
        }
        echo "  Da doi {$label}/.env sang MongoDB local.\n";
    }
    echo "[4/4] HOAN TAT! Mo MongoDB Compass > localhost:27017 > {$dbName}.\n";
    echo "Trong VS Code chay: php artisan optimize:clear\n";
    echo "Sau do: php artisan serve --no-reload\n";
    echo "Ghi chu: file backup .env chua mat khau, KHONG chia se / push GitHub.\n";
} catch (\Throwable $e) {
    fwrite(STDERR, "LOI: " . hideCredentials($e->getMessage()) . "\n");
    fwrite(STDERR, "Chua doi ket noi Laravel neu chuong trinh chua bao [3/4].\n");
    fwrite(STDERR, "Neu loi Atlas: kiem tra tai khoan, IP duoc phep tren Atlas, hoac hoi chu du an.\n");
    exit(1);
}
