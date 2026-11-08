<?php
/**
 * Расширенная система аудита с логированием в файл и базу данных
 */

class AuditLogger {
    private $db;
    private $logFile;
    
    public function __construct($database) {
        $this->db = $database;
        $this->logFile = (defined('SDO_LOG_DIR') ? SDO_LOG_DIR : __DIR__ . '/../logs') . '/audit.log';
        
        // Создаем директорию для логов если не существует
        if (function_exists('sdoDemoMode') && sdoDemoMode()) { return; }
        $logDir = dirname($this->logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        // Schema is managed outside request handling; reading logs must not run DDL.
    }
    
    public function log($action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
        if (function_exists('sdoDemoMode') && sdoDemoMode()) { return; }
        $userId = $_SESSION['user_id'] ?? null;
        $username = $_SESSION['username'] ?? 'Гость';
        $ipAddress = $this->getClientIP();
        $userAgent = mb_convert_encoding((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 'UTF-8', 'UTF-8');
        
        // Логирование в базу данных
        $this->logToDatabase($userId, $username, $action, $tableName, $recordId, $oldValues, $newValues, $ipAddress, $userAgent);
        
        // Логирование в файл
        $this->logToFile($userId, $username, $action, $tableName, $recordId, $ipAddress, $userAgent);
    }
    
    private function logToDatabase($userId, $username, $action, $tableName, $recordId, $oldValues, $newValues, $ipAddress, $userAgent) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO audit_log (user_id, username, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $userId,
                $username,
                mb_strcut((string)$action,0,255,'UTF-8'),
                $tableName,
                $recordId,
                $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
                $ipAddress,
                mb_strcut($userAgent,0,2000,'UTF-8')
            ]);
        } catch (Exception $e) {
            error_log("Audit log database error: " . $e->getMessage());
        }
    }
    
    private function logToFile($userId, $username, $action, $tableName, $recordId, $ipAddress, $userAgent) {
        $entry = ['time'=>date(DATE_ATOM),'user_id'=>$userId,'username'=>$username,
            'ip'=>$ipAddress,'action'=>$action,'table'=>$tableName,'record_id'=>$recordId,
            'user_agent'=>mb_strcut($userAgent,0,2000,'UTF-8')];
        if (file_put_contents($this->logFile, json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n", FILE_APPEND | LOCK_EX) === false) {
            error_log('SDO audit file unavailable');
        }
    }

    private function getClientIP() {
        // Only trust the peer supplied by the web server. Forwarded headers are untrusted.
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
    }

    public function getRecentLogs($limit = 200) {
        try {
            $limit = max(1, min(1000, (int)$limit)); // Приведение к целому числу для безопасности
            $stmt = $this->db->prepare("
                SELECT * FROM audit_log 
                ORDER BY created_at DESC 
                LIMIT " . $limit
            );
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error fetching audit logs: " . $e->getMessage());
            return [];
        }
    }
    
    public function getLogsByUser($userId, $limit = 50) {
        try {
            $limit = max(1, min(1000, (int)$limit)); // Приведение к целому числу для безопасности
            $stmt = $this->db->prepare("
                SELECT * FROM audit_log 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT " . $limit
            );
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error fetching user audit logs: " . $e->getMessage());
            return [];
        }
    }
    
    public function getLogsByDateRange($startDate, $endDate, $limit = 200) {
        try {
            $limit = max(1, min(1000, (int)$limit)); // Приведение к целому числу для безопасности
            $stmt = $this->db->prepare("
                SELECT * FROM audit_log 
                WHERE created_at BETWEEN ? AND ? 
                ORDER BY created_at DESC 
                LIMIT " . $limit
            );
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error fetching audit logs by date: " . $e->getMessage());
            return [];
        }
    }
    
    public function cleanupOldLogs($daysToKeep = 365) {
        try {
            $daysToKeep = max(1, min(36500, (int)$daysToKeep));
            $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysToKeep} days"));
            $stmt = $this->db->prepare("DELETE FROM audit_log WHERE created_at < ?");
            $stmt->execute([$cutoffDate]);
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Error cleaning up audit logs: " . $e->getMessage());
            return 0;
        }
    }
}

// Глобальная функция для удобного логирования
function auditLog($action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
    global $pdo;
    static $logger = null;
    
    if ($logger === null) {
        $logger = new AuditLogger($pdo);
    }
    
    $logger->log($action, $tableName, $recordId, $oldValues, $newValues);
}
?>