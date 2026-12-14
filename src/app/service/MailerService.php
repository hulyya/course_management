<?php

namespace src\app\service;

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

class MailerService
{
    private Mailer $mailer;
    private string $fromAddress;

    public function __construct()
    {
        $dsn = 'smtp:';
        $this->fromAddress = 'test@test.de';

        $transport = Transport::fromDsn($dsn);
        $this->mailer = new Mailer($transport);
    }

    public function sendHtmlMail(string $toEmail, string $subject, string $htmlBody): void
    {
        $mail = (new Email())
            ->from($this->fromAddress)
            ->to($toEmail)
            ->subject($subject)
            ->html($htmlBody);

        $this->mailer->send($mail);
    }
}
