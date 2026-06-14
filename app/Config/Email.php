<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    /**
     * @var string
     */
    public $fromEmail = '';

    /**
     * @var string
     */
    public $fromName = '';

    /**
     * @var string
     */
    public $recipients;

    /**
     * @var string
     */
    public $userAgent = 'CodeIgniter';

    /**
     * @var string
     */
    public $protocol = 'smtp';

    /**
     * @var string
     */
    public $mailPath = '/usr/sbin/sendmail';

    /**
     * @var string
     */
    public $SMTPHost = '';

    /**
     * @var bool
     */
    public $SMTPAuth = true;

    /**
     * @var string
     */
    public $SMTPUser = '';

    /**
     * @var string
     */
    public $SMTPPass = '';

    /**
     * @var int
     */
    public $SMTPPort = 587;

    /**
     * @var int
     */
    public $SMTPTimeout = 5;

    /**
     * @var string
     */
    public $SMTPCrypto = 'tls';

    /**
     * @var bool
     */
    public $wordWrap = true;

    /**
     * @var int
     */
    public $wrapChars = 76;

    /**
     * @var string
     */
    public $mailType = 'html';

    /**
     * @var string
     */
    public $charset = 'UTF-8';

    /**
     * @var bool
     */
    public $validate = false;

    /**
     * @var int
     */
    public $priority = 3;

    /**
     * @var string
     */
    public $CRLF = "\r\n";

    /**
     * @var string
     */
    public $newline = "\r\n";

    /**
     * @var bool
     */
    public $BCCBatchMode = false;

    /**
     * @var int
     */
    public $BCCBatchSize = 200;

    /**
     * @var bool
     */
    public $DSN = false;
}