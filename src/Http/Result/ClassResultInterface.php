<?php

namespace Loco\Http\Result;

use GuzzleHttp\Command\ResultInterface;
use Psr\Http\Message\ResponseInterface;

interface ClassResultInterface extends ResultInterface
{
    /**
     * @param ResponseInterface $response
     *
     * @return ClassResultInterface
     */
    public static function fromResponse(ResponseInterface $response);
}
