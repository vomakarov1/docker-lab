<?php
// Проверка доступа к директории, БД MySQL, Redis, сетевому адресу и информации о HTTP-запросе

// Конфигурация
$config = [
    'dir_tmp' => '/mount/tmp', // Проверяемая директория
    'dir_host' => '/mount/host', // Проверяемая директория
    'mysql' => [
        'host' => 'sql.d',
        'user' => 'admin',
        'password' => '111111',
        'database' => 'app_db'
    ],
    'redis' => [
        'host' => 'redis.d',
        'port' => 6380
    ],
    'network_address' => 'ipr.lan:6080'
];

// Функция для проверки директории
function checkDirectory($path) {
    $result = [
        'readable' => is_readable($path),
        'writable' => is_writable($path),
        'exists' => file_exists($path),
        'is_dir' => is_dir($path)
    ];
    
    return $result;
}

// Функция для проверки MySQL
function checkMySQL($host, $user, $password, $database) {
    try {
        $dsn = "mysql:host=$host;dbname=$database;charset=utf8";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 2 // Таймаут 2 секунды
        ];
        
        $pdo = new PDO($dsn, $user, $password, $options);
        
        // Проверяем доступ к таблицам
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        
        return [
            'connected' => true,
            'tables_count' => count($tables)
        ];
    } catch (Exception $e) {
        return [
            'connected' => false,
            'error' => $e->getMessage()
        ];
    }
}

// Функция для проверки Redis
function checkRedis($host, $port) {
    try {
        $redis = new Redis();
        $connected = $redis->connect($host, $port, 2); // Таймаут 2 секунды
        
        if (!$connected) {
            throw new Exception("Connection failed");
        }
        
        // Проверяем доступность
        $redis->set('test_connection', 'ok', 5); // Ключ на 5 секунд
        $value = $redis->get('test_connection');
        
        return [
            'connected' => true,
            'ping' => $redis->ping() == '+PONG',
            'test_value' => $value === 'ok'
        ];
    } catch (Exception $e) {
        return [
            'connected' => false,
            'error' => $e->getMessage()
        ];
    }
}

// Функция для проверки сетевого адреса
function checkNetworkAddress($address) {
    $parts = explode(':', $address);
    $host = $parts[0];
    $port = $parts[1] ?? 80;
    
    try {
        $fp = @fsockopen($host, $port, $errno, $errstr, 2); // Таймаут 2 секунды
        
        if ($fp) {
            fclose($fp);
            return [
                'reachable' => true,
                'host' => $host,
                'port' => $port
            ];
        } else {
            throw new Exception("$errstr ($errno)");
        }
    } catch (Exception $e) {
        return [
            'reachable' => false,
            'host' => $host,
            'port' => $port,
            'error' => $e->getMessage()
        ];
    }
}

// Получаем информацию о HTTP-запросе
function getRequestInfo() {
    return [
        'client_ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'server_ip' => $_SERVER['SERVER_ADDR'] ?? null,
        'server_port' => $_SERVER['SERVER_PORT'] ?? null,
        'request_method' => $_SERVER['REQUEST_METHOD'] ?? null,
        'request_uri' => $_SERVER['REQUEST_URI'] ?? null,
        'http_host' => $_SERVER['HTTP_HOST'] ?? null,
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ];
}

// Выполняем проверки
$results = [
    'dir_tmp' => checkDirectory($config['dir_tmp']),
    'dir_host' => checkDirectory($config['dir_host']),
    'mysql' => checkMySQL(
        $config['mysql']['host'],
        $config['mysql']['user'],
        $config['mysql']['password'],
        $config['mysql']['database']
    ),
    'redis' => checkRedis(
        $config['redis']['host'],
        $config['redis']['port']
    ),
    'network' => checkNetworkAddress($config['network_address']),
    'request' => getRequestInfo()
];

// Выводим результаты в JSON
header('Content-Type: application/json');
echo json_encode($results, JSON_PRETTY_PRINT);
?>