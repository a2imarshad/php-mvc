<?php

namespace App\Core;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    protected PHPMailer $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);

        $config = config('mail');

        // Server settings
        $this->mail->isSMTP();
        $this->mail->Host = $config['host'];
        // $this->mail->SMTPAuth = true;
        // $this->mail->Username = $config['username'];
        // $this->mail->Password = $config['password'];
        $this->mail->SMTPKeepAlive = true;
        // $this->mail->SMTPSecure = $config['encryption'] ?? PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = $config['port'];

        // Default sender
        $this->mail->setFrom($config['from_address'], $config['from_name']);
        $this->mail->isHTML(true);

        $this->mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ]
        ];
    }

    /**
     * Send email
     * @param string $to       recipient email
     * @param string $subject  email subject
     * @param string $view     view file name (in resources/views/emails)
     * @param array  $data     variables passed to view
     */
    public function send(string $to, string $subject, string $view, array $data = [])
    {
        try {
            $bodyFile = view_path("emails/$view");
            if (! file_exists($bodyFile)) {
                throw new Exception("Email view [{$view}] not found.");
            }

            $body = file_get_contents($bodyFile);

            // Replace variables like {{ name }}
            foreach ($data as $key => $value) {
                $body = str_replace('{{ '.$key.' }}', htmlspecialchars($value), $body);
            }

            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;

            $this->mail->send();
            return true;
        } catch (Exception $e) {
            throw new Exception("Mailer Error: {$this->mail->ErrorInfo}");
        }
    }
}
