<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = '';
    public string $fromName   = '';
    public string $protocol = 'smtp';
    public string $SMTPHost = '';
    public string $SMTPUser = '';
    public string $SMTPPass = '';
    public int $SMTPPort = 25;
    public string $SMTPCrypto = '';
    public string $mailType = 'html';
    public string $charset = 'utf-8';
    public bool $wordWrap = true;

    public function __construct()
    {
        // Load .env values into the email configuration
        $this->fromEmail = env('email.fromEmail');
        $this->fromName = env('email.fromName');
        $this->SMTPHost = env('email.SMTPHost');
        $this->SMTPUser = env('email.SMTPUser');
        $this->SMTPPass = env('email.SMTPPass');
        $this->SMTPPort = env('email.SMTPPort');
        $this->SMTPCrypto = env('email.SMTPCrypto');
        $this->mailType = env('email.mailType');
        $this->charset = env('email.charset');
        $this->wordWrap = env('email.wordWrap');
    }
}
