<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class ResendApiTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $apiKey,
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (trim($this->apiKey) === '') {
            throw new TransportException('RESEND_API_KEY belum dikonfigurasi.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $fromAddresses = $this->formatAddresses($email->getFrom());
        if ($fromAddresses === []) {
            $fallbackAddress = (string) config('mail.from.address');
            $fallbackName = (string) config('mail.from.name');
            $fromAddresses[] = $fallbackName !== ''
                ? "{$fallbackName} <{$fallbackAddress}>"
                : $fallbackAddress;
        }

        $payload = [
            'from' => $fromAddresses[0],
            'to' => $this->formatAddresses($email->getTo()),
            'subject' => (string) $email->getSubject(),
        ];

        if (($html = $email->getHtmlBody()) !== null) {
            $payload['html'] = (string) $html;
        }

        if (($text = $email->getTextBody()) !== null) {
            $payload['text'] = (string) $text;
        }

        if (($cc = $this->formatAddresses($email->getCc())) !== []) {
            $payload['cc'] = $cc;
        }

        if (($bcc = $this->formatAddresses($email->getBcc())) !== []) {
            $payload['bcc'] = $bcc;
        }

        if (($replyTo = $this->formatAddresses($email->getReplyTo())) !== []) {
            $payload['reply_to'] = $replyTo;
        }

        $response = Http::withToken($this->apiKey)
            ->connectTimeout(5)
            ->timeout(10)
            ->acceptJson()
            ->post('https://api.resend.com/emails', $payload);

        if (! $response->successful()) {
            throw new TransportException(
                'Resend API gagal (HTTP '.$response->status().'): '.$response->body()
            );
        }
    }

    /**
     * @param  Address[]  $addresses
     * @return string[]
     */
    private function formatAddresses(array $addresses): array
    {
        return array_map(
            static fn (Address $address): string => $address->getName() !== ''
                ? sprintf('%s <%s>', $address->getName(), $address->getAddress())
                : $address->getAddress(),
            $addresses
        );
    }

    public function __toString(): string
    {
        return 'resend_api';
    }
}
