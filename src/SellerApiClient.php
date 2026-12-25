<?php

namespace Opotopo\SellerApi;

use Closure;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;

class SellerApiClient
{
    public const API_KEY_HEADER = 'X-API-Key';

    public const IDEMPOTENCY_HEADER = 'Idempotency-Key';

    public const CONTENT_TYPE_HEADER = 'Content-Type';

    private const ACCEPT_HEADER = 'Accept';

    private const LANGUAGE_HEADER = 'Accept-Language';

    private const RETRY_AFTER_HEADER = 'Retry-After';

    private const JSON = 'application/json';

    private const OCTET_STREAM = 'application/octet-stream';

    private const ANY = '*/*';

    private const INSTANT = 'Y-m-d\TH:i:s.v\Z';

    private const MICROS_PER_MILLI = 1000;

    private const MILLIS_PER_SECOND = 1000;

    private readonly Closure $sleep;

    public function __construct(
        private readonly ClientInterface $http,
        private readonly RequestFactoryInterface $requests,
        private readonly StreamFactoryInterface $streams,
        public readonly ClientConfig $config,
        ?Closure $sleep = null,
    ) {
        $this->sleep = $sleep ?? static fn (int $millis) => usleep($millis * self::MICROS_PER_MILLI);
    }

    /**
     * @param  array<string, string|int>  $path
     * @param  array<string, mixed>  $query
     * @return array<array-key, mixed>
     */
    public function json(
        string $method,
        string $uri,
        array $path = [],
        array $query = [],
        ?ApiModel $body = null,
        ?string $idempotencyKey = null,
    ): array {
        $request = $this->request($method, $uri, $path, $query)->withHeader(self::ACCEPT_HEADER, self::JSON);
        if ($body !== null) {
            $request = $request
                ->withHeader(self::CONTENT_TYPE_HEADER, self::JSON)
                ->withBody($this->streams->createStream(json_encode($body, JSON_THROW_ON_ERROR)));
        }
        if ($idempotencyKey !== null) {
            $request = $request->withHeader(self::IDEMPOTENCY_HEADER, $idempotencyKey);
        }

        return ApiException::decode($this->send($request));
    }

    /**
     * @param  array<string, string|int>  $path
     * @param  array<string, mixed>  $query
     */
    public function stream(string $method, string $uri, array $path = [], array $query = []): StreamInterface
    {
        return $this->send($this->request($method, $uri, $path, $query)->withHeader(self::ACCEPT_HEADER, self::ANY))->getBody();
    }

    public function put(string $url, array $headers, StreamInterface|string $content): ResponseInterface
    {
        $request = $this->requests->createRequest('PUT', $url)
            ->withHeader(self::CONTENT_TYPE_HEADER, $headers[self::CONTENT_TYPE_HEADER] ?? self::OCTET_STREAM)
            ->withBody(is_string($content) ? $this->streams->createStream($content) : $content);
        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        return $this->send($request);
    }

    public static function idempotencyKey(): string
    {
        return bin2hex(random_bytes(16));
    }

    public static function instant(?DateTimeInterface $moment): ?string
    {
        return $moment === null
            ? null
            : DateTimeImmutable::createFromInterface($moment)->setTimezone(new DateTimeZone('UTC'))->format(self::INSTANT);
    }

    private function request(string $method, string $uri, array $path, array $query): RequestInterface
    {
        foreach ($path as $name => $value) {
            $uri = str_replace('{'.$name.'}', rawurlencode((string) $value), $uri);
        }
        $parameters = [];
        foreach ($query as $name => $value) {
            foreach (is_array($value) ? $value : [$value] as $item) {
                if ($item !== null) {
                    $parameters[] = rawurlencode($name).'='.rawurlencode(is_bool($item) ? var_export($item, true) : (string) $item);
                }
            }
        }

        $request = $this->requests
            ->createRequest($method, rtrim($this->config->url, '/').$uri.($parameters === [] ? '' : '?'.implode('&', $parameters)))
            ->withHeader(self::API_KEY_HEADER, $this->config->key);

        return $this->config->language === null ? $request : $request->withHeader(self::LANGUAGE_HEADER, $this->config->language);
    }

    private function send(RequestInterface $request): ResponseInterface
    {
        $times = max(1, $this->config->retryTimes);
        for ($attempt = 1; ; $attempt++) {
            $body = $request->getBody();
            if ($body->isSeekable()) {
                $body->rewind();
            }
            try {
                $response = $this->http->sendRequest($request);
            } catch (NetworkExceptionInterface $failure) {
                if ($attempt >= $times) {
                    throw $failure;
                }
                $this->sleep($this->config->retrySleepMs);

                continue;
            }
            $status = $response->getStatusCode();
            if ($status >= 200 && $status < 300) {
                return $response;
            }
            if ($attempt >= $times || ! ApiException::transient($response)) {
                throw new ApiException($response);
            }
            $this->sleep($this->pause($response));
        }
    }

    private function sleep(int $millis): void
    {
        ($this->sleep)($millis);
    }

    private function pause(ResponseInterface $response): int
    {
        $retryAfter = $response->getHeaderLine(self::RETRY_AFTER_HEADER);

        return is_numeric($retryAfter) ? (int) $retryAfter * self::MILLIS_PER_SECOND : $this->config->retrySleepMs;
    }
}
