<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class Utils {

    public static function redirect($url) {
        header("Location: $url");
        exit;
    }
    

    public static function formatDate($date, $format = 'M j, Y') {
        return date($format, strtotime($date));
    }
    

    public static function timeElapsed($datetime) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);
        
        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;
        
        $string = [
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        ];
        
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }
        
        if (!$string) {
            return 'just now';
        }
        
        $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }
    

    public static function paginate($currentPage, $totalPages, $urlPattern) {
        if ($totalPages <= 1) {
            return '';
        }
        
        $pagination = '<div class="pagination">';
        

        if ($currentPage > 1) {
            $pagination .= '<a href="' . sprintf($urlPattern, $currentPage - 1) . '" class="page-link">&laquo; Previous</a>';
        } else {
            $pagination .= '<span class="page-link disabled">&laquo; Previous</span>';
        }
        

        $range = 2;
        for ($i = max(1, $currentPage - $range); $i <= min($totalPages, $currentPage + $range); $i++) {
            if ($i == $currentPage) {
                $pagination .= '<span class="page-link active">' . $i . '</span>';
            } else {
                $pagination .= '<a href="' . sprintf($urlPattern, $i) . '" class="page-link">' . $i . '</a>';
            }
        }
        

        if ($currentPage < $totalPages) {
            $pagination .= '<a href="' . sprintf($urlPattern, $currentPage + 1) . '" class="page-link">Next &raquo;</a>';
        } else {
            $pagination .= '<span class="page-link disabled">Next &raquo;</span>';
        }
        
        $pagination .= '</div>';
        
        return $pagination;
    }
    

    public static function truncate($text, $length = 100, $append = '...') {
        if (strlen($text) <= $length) {
            return $text;
        }
        
        $text = substr($text, 0, $length);
        $text = substr($text, 0, strrpos($text, ' '));
        
        return $text . $append;
    }
    

    public static function randomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        return $randomString;
    }
    

    public static function displayError($message) {
        return '<div class="alert alert-danger">' . $message . '</div>';
    }
    

    public static function displaySuccess($message) {
        return '<div class="alert alert-success">' . $message . '</div>';
    }
    

    public static function displayInfo($message) {
        return '<div class="alert alert-info">' . $message . '</div>';
    }
    

    public static function displayWarning($message) {
        return '<div class="alert alert-warning">' . $message . '</div>';
    }
    

    public static function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
    

    public static function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    

    public static function getClientIp() {
        $ipAddress = '';
        
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipAddress = $_SERVER['HTTP_CLIENT_IP'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipAddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ipAddress = $_SERVER['HTTP_X_FORWARDED'];
        } else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipAddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_FORWARDED'])) {
            $ipAddress = $_SERVER['HTTP_FORWARDED'];
        } else if (isset($_SERVER['REMOTE_ADDR'])) {
            $ipAddress = $_SERVER['REMOTE_ADDR'];
        }
        
        return $ipAddress;
    }
    

    public static function logActivity($userId, $action, $db, $details = '') {
        $db->insert('activity_logs', [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip_address' => self::getClientIp(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}