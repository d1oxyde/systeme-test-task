<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use App\Tests\Support\FunctionalTester;
use LogicException;

use function array_combine;
use function explode;
use function http_build_query;
use function json_decode;
use function method_exists;
use function preg_match;
use function preg_match_all;
use function str_replace;

abstract class AbstractEndpointCest
{
    private FunctionalTester $actor;
    private ?string $endpoint = null;

    abstract protected function getEndpoint(): string;

    public function _before(FunctionalTester $I): void
    {
        $this->actor = $I;

        if (null === $this->endpoint) {
            $endpoint = $this->getEndpoint();
            $this->isEndpointValid($endpoint);
            $this->endpoint = $endpoint;
        }
    }

    private function isEndpointValid(string $endpoint): void
    {
        if (preg_match('#^([A-Z]+) (/|(/[a-zA-Z0-9{}/-]*)?([^/]))$#', $endpoint)) {
            return;
        }

        throw new LogicException(
            static::class . '::getEndpoint() should return an endpoint of the'
            . ' pattern "{METHOD} /path" (example: "POST /example", without slash at the end).',
        );
    }

    protected function sendRequest(
        array $placeholders = [],
        array $body = [],
        array $queryParams = [],
    ): array {
        [$method, $path] = explode(' ', $this->endpoint);

        $this->replacePlaceholdersWithValues($path, $placeholders);
        $this->passQueryParameters($path, $queryParams);

        $sendMethod = $this->resolveSendMethod($method);

        if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
            $this->actor->haveHttpHeader('Content-Type', 'application/json');
        }

        $this->actor->{$sendMethod}($path, $body);

        return json_decode($this->actor->grabResponse(), true) ?? [];
    }

    private function replacePlaceholdersWithValues(string &$path, array $placeholders): void
    {
        preg_match_all('/\{([\w\S]+)}/', $path, $matches);

        $patterns = array_combine($matches[1], $matches[0]);
        if (empty($patterns)) {
            return;
        }

        foreach ($patterns as $token => $pattern) {
            if (!isset($placeholders[$token])) {
                throw new LogicException(
                    "No value specified for placeholder \"$pattern\" in endpoint \"{$this->getEndpoint()}\"",
                );
            }

            $path = str_replace($pattern, $placeholders[$token], $path);
        }
    }

    private function passQueryParameters(string &$path, array $queryParams): void
    {
        if (empty($queryParams)) {
            return;
        }

        $path .= '?' . http_build_query($queryParams);
    }

    private function resolveSendMethod(string $method): string
    {
        $method = ucfirst(strtolower($method));
        $sendMethodName = 'send' . $method;

        if (!method_exists($this->actor, $sendMethodName)) {
            throw new LogicException('Received unexpected method ' . $method);
        }

        return $sendMethodName;
    }
}
