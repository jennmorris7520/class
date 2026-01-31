<?php

include_once '/var/www/html/errorCheck/index.php';

class Host {
    
    public function getURL(){
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        //directory and files listing
        $dirFile = $_SERVER['PHP_SELF'];
        //domain or IP
        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

        //folder or directories
        $uri = $_SERVER['REQUEST_URI'];

        return $protocol . "://" . $host;
    }
}

