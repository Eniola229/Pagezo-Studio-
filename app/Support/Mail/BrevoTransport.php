<?php

declare(strict_types=1);

namespace App\Support\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/** Sends mail through the Brevo transactional email API. */
class BrevoTransport extends AbstractTransport
{
    public function __construct(private readonly ?string $key, private readonly string $endpoint)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (! $this->key) {
            throw new \RuntimeException('BREVO_API_KEY is not set.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $from = $email->getFrom()[0] ?? null;

        $address = fn (Address $a): array => array_filter(['email' => $a->getAddress(), 'name' => $a->getName() ?: null]);

        $payload = [
            'sender' => $from ? $address($from) : null,
            'to' => array_map($address, $email->getTo()),
            'subject' => $email->getSubject(),
            'htmlContent' => $email->getHtmlBody() ?: nl2br(e((string) $email->getTextBody())),
            'textContent' => $email->getTextBody() ?: strip_tags((string) $email->getHtmlBody()),
        ];

        if ($email->getCc()) {
            $payload['cc'] = array_map($address, $email->getCc());
        }
        if ($email->getBcc()) {
            $payload['bcc'] = array_map($address, $email->getBcc());
        }
        if ($email->getReplyTo()) {
            $payload['replyTo'] = $address($email->getReplyTo()[0]);
        }

        $headers = [];
        foreach (['List-Unsubscribe', 'List-Unsubscribe-Post'] as $name) {
            if ($email->getHeaders()->has($name)) {
                $headers[$name] = $email->getHeaders()->get($name)->getBodyAsString();
            }
        }
        if ($headers) {
            $payload['headers'] = $headers;
        }

        Http::withHeaders(['api-key' => $this->key, 'accept' => 'application/json'])
            ->timeout(20)
            ->retry(2, 500, throw: false)
            ->post($this->endpoint, array_filter($payload, fn ($v) => $v !== null))
            ->throw();
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
