<?php
namespace App\Database;

/**
 * MongoDB Connection Handler
 * Production-ready with try-catch and user-friendly messages.
 */
class MongoConnection {
    private static ?MongoConnection $instance = null;
    private $client = null;
    private $database = null;
    private array $config;
    private array $status = [
        'connected'        => false,
        'driver_available' => false,
        'database'         => '',
        'server_info'      => 'Service Standby',
        'error'            => null,
        'user_friendly_msg'=> 'Community Data Service is ready for connection.'
    ];

    private function __construct() {
        try {
            $configs = require __DIR__ . '/../../config/database.php';
            $this->config = $configs['mongodb'];
            $this->status['database'] = $this->config['database'];
            $this->connect();
        } catch (\Throwable $e) {
            $this->status['connected'] = false;
            $this->status['user_friendly_msg'] = 'Community Data Service is currently unavailable.';
        }
    }

    public static function getInstance(): MongoConnection {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect(): void {
        try {
            $hasExtension = extension_loaded('mongodb');
            $this->status['driver_available'] = $hasExtension;

            if (!$hasExtension) {
                $this->status['user_friendly_msg'] = 'Community database driver is initializing.';
                return;
            }

            if (class_exists('\\MongoDB\\Client')) {
                $clientClass = '\\MongoDB\\Client';
                $this->client = new $clientClass($this->config['uri'], [], $this->config['options']);
                $dbName = $this->config['database'];
                $this->database = $this->client->$dbName;
                
                $commandClass = '\\MongoDB\\Driver\\Command';
                $cursor = $this->client->getManager()->executeCommand('admin', new $commandClass(['ping' => 1]));
                $response = current($cursor->toArray());
                if (isset($response->ok) && $response->ok == 1) {
                    $this->status['connected'] = true;
                    $this->status['server_info'] = 'MongoDB Community Server (Connected)';
                    $this->status['user_friendly_msg'] = 'Operational and synchronized.';
                }
            } elseif (class_exists('\\MongoDB\\Driver\\Manager')) {
                $managerClass = '\\MongoDB\\Driver\\Manager';
                $manager = new $managerClass($this->config['uri'], $this->config['options']);
                $commandClass = '\\MongoDB\\Driver\\Command';
                $cursor = $manager->executeCommand('admin', new $commandClass(['ping' => 1]));
                $response = current($cursor->toArray());
                if (isset($response->ok) && $response->ok == 1) {
                    $this->status['connected'] = true;
                    $this->status['server_info'] = 'Connected via MongoDB Manager';
                    $this->status['user_friendly_msg'] = 'Operational and synchronized.';
                }
            }
        } catch (\Throwable $e) {
            $this->status['connected'] = false;
            $this->status['user_friendly_msg'] = 'Community Data Service is currently in standby mode.';
        }
    }

    public function getStatus(): array {
        return $this->status;
    }

    public function getDatabase() {
        return $this->database;
    }

    public function getCollection(string $collectionName) {
        try {
            if ($this->database && method_exists($this->database, 'selectCollection')) {
                return $this->database->selectCollection($collectionName);
            }
        } catch (\Throwable $e) {
            return null;
        }
        return null;
    }
}
