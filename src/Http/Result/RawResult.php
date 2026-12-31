<?php

namespace Loco\Http\Result;

use GuzzleHttp\Command\Result;
use Psr\Http\Message\ResponseInterface;

/**
 * Response class for endpoints that return raw, unstructured data that will not be unserialized.
 * Extends Result because Guzzle requires it. Get the data by casting to string; toArray() is always empty.
 */
class RawResult extends Result implements ClassResultInterface
{
    private $source;

    /**
     * Create a response model object from a completed command
     *
     * @param ResponseInterface $response
     *
     * @return RawResult
     *
     * @throws \RuntimeException if response is empty
     */
    public static function fromResponse(ResponseInterface $response)
    {
        if (204 === $response->getStatusCode()) {
            throw new \RuntimeException('Response contains no data');
        }
        $result = new self();

        return $result->init($response);
    }

    /**
     * Initialize from http response
     *
     * @internal
     *
     * @param ResponseInterface $response
     *
     * @return ClassResultInterface
     */
    protected function init(ResponseInterface $response)
    {
        $this->source = $response->getBody()->__toString();

        return $this;
    }

    /**
     * Get raw data.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->source;
    }
}
