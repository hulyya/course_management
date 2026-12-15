<?php
namespace src\app\service;

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;
use Symfony\Component\Yaml\Yaml;

class MailerService
{
    private Mailer $mailer;
    private string $fromAddress;

    public function __construct(){
        $config = Yaml::parseFile(dirname(__DIR__, 3) . '/config/mail.yaml');

        $this->fromAddress = $config['mailer']['from'];
        $this->mailer = new Mailer(Transport::fromDsn($config['mailer']['dsn']));
    }

    public function sendHtmlMail(string $toEmail, string $subject, string $htmlBody): void{
        $mail = (new Email())
            ->from($this->fromAddress)
            ->to($toEmail)
            ->subject($subject)
            ->html($htmlBody);

        $this->mailer->send($mail);
    }
}