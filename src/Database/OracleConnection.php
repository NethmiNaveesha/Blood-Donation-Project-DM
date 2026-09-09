<?php
namespace App\Database;

use PDO;
use PDOException;

/**
 * Oracle Database Connection Handler
 * Production-ready with comprehensive try-catch and user-friendly messages.
 */
class OracleConnection {
    private static ?OracleConnection $instance = null;
    private $conn = null;
    private array $config;
    private array $status = [
        'connected'        => false,
        'driver'           => 'none',
        'server_info'      => 'Service Standby',
        'error'            => null,
        'driver_available' => false,
        'user_friendly_msg'=> 'Enterprise Database Service is ready for connection.'
    ];

    private function __construct() {
        try {
            $configs = require __DIR__ . '/../../config/database.php';
            $this->config = $configs['oracle'];
            $this->connect();
        } catch (\Throwable $e) {
            $this->status['connected'] = false;
            $this->status['user_friendly_msg'] = 'Enterprise Database Service is temporarily offline.';
        }
    }

    public static function getInstance(): OracleConnection {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect(): void {
        try {
            $hasOci8 = extension_loaded('oci8');
            $hasPdoOci = extension_loaded('pdo_oci');

            if ($hasOci8) {
                $this->status['driver_available'] = true;
                $this->status['driver'] = 'oci8';
                $tns = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST={$this->config['host']})(PORT={$this->config['port']}))(CONNECT_DATA=(SERVICE_NAME={$this->config['service']})))";
                
                $conn = @oci_connect($this->config['username'], $this->config['password'], $tns, $this->config['charset']);
                if ($conn) {
                    $this->conn = $conn;
                    $this->status['connected'] = true;
                    $this->status['server_info'] = 'Oracle Database Server (Connected)';
                    $this->status['user_friendly_msg'] = 'Operational and synchronized.';
                } else {
                    $this->status['connected'] = false;
                    $this->status['user_friendly_msg'] = 'Enterprise Database Service is currently in standby mode.';
                }
            } elseif ($hasPdoOci) {
                $this->status['driver_available'] = true;
                $this->status['driver'] = 'pdo_oci';
                $tns = "oci:dbname=//{$this->config['host']}:{$this->config['port']}/{$this->config['service']};charset={$this->config['charset']}";
                $this->conn = new PDO($tns, $this->config['username'], $this->config['password'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
                $this->status['connected'] = true;
                $this->status['server_info'] = 'Oracle Database Server (Connected)';
                $this->status['user_friendly_msg'] = 'Operational and synchronized.';
            } else {
                $this->status['driver_available'] = false;
                $this->status['driver'] = 'none';
                $this->status['user_friendly_msg'] = 'Database connectivity service is initializing.';
            }
        } catch (\Throwable $e) {
            $this->status['connected'] = false;
            $this->status['user_friendly_msg'] = 'Enterprise Database Service is currently in standby mode.';
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function getStatus(): array {
        return $this->status;
    }

    /**
     * Execute a SQL query and return rows as associative arrays with try-catch
     */
    public function query(string $sql, array $bindings = []): array {
        if (!$this->status['connected']) {
            return [];
        }

        try {
            if ($this->status['driver'] === 'oci8' && $this->conn) {
                $stmt = @oci_parse($this->conn, $sql);
                if (!$stmt) {
                    return [];
                }
                foreach ($bindings as $key => $val) {
                    @oci_bind_by_name($stmt, $key, $bindings[$key]);
                }
                $executed = @oci_execute($stmt);
                if (!$executed) {
                    return [];
                }
                $results = [];
                while ($row = @oci_fetch_array($stmt, OCI_ASSOC + OCI_RETURN_NULLS)) {
                    $results[] = array_change_key_case($row, CASE_LOWER);
                }
                @oci_free_statement($stmt);
                return $results;
            } elseif ($this->status['driver'] === 'pdo_oci' && $this->conn) {
                $stmt = $this->conn->prepare($sql);
                $stmt->execute($bindings);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return array_map(function($r) {
                    return array_change_key_case($r, CASE_LOWER);
                }, $rows);
            }
        } catch (\Throwable $e) {
            // Silently suppress in production; return empty collection
            return [];
        }

    }

    /**
     * Execute a DML statement (INSERT, UPDATE, DELETE) with auto-commit
     */
    public function execute(string $sql, array $bindings = []): bool {
        if (!$this->status['connected'] || !$this->conn) {
            return false;
        }

        try {
            if ($this->status['driver'] === 'oci8') {
                $stmt = @oci_parse($this->conn, $sql);
                if (!$stmt) {
                    return false;
                }
                foreach ($bindings as $key => &$val) {
                    $paramName = (strpos($key, ':') === 0) ? $key : (':' . $key);
                    @oci_bind_by_name($stmt, $paramName, $val);
                }
                $result = @oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);
                @oci_free_statement($stmt);
                return (bool)$result;
            } elseif ($this->status['driver'] === 'pdo_oci') {
                $stmt = $this->conn->prepare($sql);
                return (bool)$stmt->execute($bindings);
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }

    /**
     * Execute a PL/SQL procedure with bind parameters with try-catch
     */
    public function executeProcedure(string $procedureName, array &$params): bool {
        if (!$this->status['connected'] || $this->status['driver'] !== 'oci8' || !$this->conn) {
            return false;
        }

        try {
            $paramPlaceholders = [];
            foreach ($params as $paramName => $paramConfig) {
                $paramPlaceholders[] = ':' . $paramName;
            }
            $callSql = "BEGIN {$procedureName}(" . implode(', ', $paramPlaceholders) . "); END;";
            $stmt = @oci_parse($this->conn, $callSql);
            if (!$stmt) {
                return false;
            }

            foreach ($params as $paramName => &$paramConfig) {
                $type = $paramConfig['type'] ?? SQLT_CHR;
                $maxLen = $paramConfig['length'] ?? -1;
                @oci_bind_by_name($stmt, ':' . $paramName, $paramConfig['value'], $maxLen, $type);
            }

            $result = @oci_execute($stmt);
            @oci_free_statement($stmt);
            return (bool)$result;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
