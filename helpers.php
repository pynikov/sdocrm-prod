<?php
// helpers.php
declare(strict_types=1);

// Include database connection for renderStatusLabel function
require_once __DIR__ . '/db.php';

if (!function_exists('h')) {
    function h($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('formatFileSize')) {
    function formatFileSize($bytes): string {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' ГБ';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' МБ';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' КБ';
        } else {
            return $bytes . ' байт';
        }
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date): string {
        if (!$date) return "";
        return date('d.m.Y', strtotime($date));
    }
}

/** Choose the more readable black/white text using linearized sRGB contrast. */
function statusTextColor(string $color): string {
    $hex=preg_match('/^#[0-9a-f]{6}$/iD',$color)?substr($color,1):'64748b';
    $linear=[];
    foreach([0,2,4] as $offset){$channel=hexdec(substr($hex,$offset,2))/255;$linear[]=$channel<=0.04045?$channel/12.92:pow(($channel+0.055)/1.055,2.4);}
    $luminance=0.2126*$linear[0]+0.7152*$linear[1]+0.0722*$linear[2];
    $whiteContrast=1.05/($luminance+0.05);$blackContrast=($luminance+0.05)/0.05;
    return $whiteContrast>=$blackContrast?'#fff':'#000';
}

if (!function_exists('renderStatusLabel')) {
    function renderStatusLabel($statusId): string {
        global $pdo;
        static $statusCache = [];
        if ($statusId === NULL) return "";
        if (!isset($statusCache[$statusId])) {
            $st = $pdo->prepare("SELECT name, color FROM statuses WHERE id=?");
            $st->execute([$statusId]);
            $statusCache[$statusId] = $st->fetch();
        }
        if (!$statusCache[$statusId]) {
            return "";
        }
        $name = $statusCache[$statusId]['name'];
        $color = safeStatusColor($statusCache[$statusId]['color']);
        $textColor=statusTextColor($color);
        return "<span class=\"status-label\" style=\"background-color: $color; color: $textColor;\">".h($name)."</span>";
    }
}

if (!function_exists('getFileIcon')) {
    function getFileIcon($extension): string {
        $icons = [
            'pdf' => '📄',
            'doc' => '📝',
            'docx' => '📝',
            'xls' => '📊',
            'xlsx' => '📊',
            'jpg' => '🖼️',
            'jpeg' => '🖼️',
            'png' => '🖼️',
            'gif' => '🖼️',
            'zip' => '📦',
            'rar' => '📦',
            'txt' => '📄',
        ];
        return $icons[strtolower($extension)] ?? '📄';
    }
}