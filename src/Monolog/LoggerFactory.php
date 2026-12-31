<?php
namespace App\Monolog;

use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Monolog\Registry;

class LoggerFactory {

    public static function getInstance($channel, $context) {

        $key = md5(json_encode([$channel, $context]));
        if(Registry::hasLogger($key)) {
            return Registry::getInstance($key);
        }

        $logPath = ($_SERVER['DOCUMENT_ROOT'] ?? '') . (($_ENV['APP_LOG_FOLDER'] ?? '') ?: '/log/');
        $logPath .= $channel . '/' . date('Y-m-d') . '.log';
        $logDir = pathinfo($logPath, PATHINFO_DIRNAME);
        if(!file_exists($logDir)) {
            $mode = 0775;
            if(defined('BX_DIR_PERMISSIONS') && BX_DIR_PERMISSIONS) {
                $mode = BX_DIR_PERMISSIONS;
            }
            mkdir($logDir, $mode, true);
        }

        $handler = new StreamHandler($logPath);
        $handler->setFormatter(new ArrayFormatter());

        $logger = new Logger($channel);
        $logger->pushHandler($handler);
        Registry::addLogger($logger, $key, true);

        return $logger;
    }
}
