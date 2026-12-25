<?php

namespace Opotopo\SellerApi\Webhooks;

use DateTimeImmutable;

final class ReturnStatusChanged
{
    public function __construct(
        public readonly string $webhookId,
        public readonly string $returnId,
        public readonly string $fulfillmentId,
        public readonly string $kind,
        public readonly string $status,
        public readonly ?string $cancelCause,
        public readonly ?DateTimeImmutable $dueAt,
        public readonly DateTimeImmutable $changedAt,
    ) {}

    public static function fromWebhook(string $webhookId, array $data): self
    {
        return new self(
            $webhookId,
            $data['returnId'],
            $data['fulfillmentId'],
            $data['kind'],
            $data['status'],
            $data['cancelCause'] ?? null,
            isset($data['dueAt']) ? new DateTimeImmutable($data['dueAt']) : null,
            new DateTimeImmutable($data['changedAt']),
        );
    }
}
