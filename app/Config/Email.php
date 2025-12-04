<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $protocol = 'smtp';
    public $SMTPHost = 'smtp.gmail.com';
    public $SMTPUser = 'sagarc1252@gmail.com';
    public $SMTPPass = 'nvnrxxgsywqhdmst'; // App Password, no spaces
    public $SMTPPort = 587;
    public $SMTPCrypto = 'tls';

    public string $userAgent   = 'CodeIgniter';
    public string $mailPath    = '/usr/sbin/sendmail';
    public int    $SMTPTimeout = 30;
    public bool   $SMTPKeepAlive = false;
    public bool   $wordWrap      = true;
    public string $mailType      = 'html';
    public string $charset       = 'UTF-8';
    public bool   $validate      = false;
    public int    $priority      = 3;
    public string $CRLF          = "\r\n";
    public string $newline       = "\r\n";
    public bool   $BCCBatchMode  = false;
    public int    $BCCBatchSize  = 200;
    public bool   $DSN           = false;
}
