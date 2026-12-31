<?php

namespace Loco\Http;

use GuzzleHttp\Command\CommandInterface;
use GuzzleHttp\Command\Guzzle\SchemaValidator;
use GuzzleHttp\Command\Guzzle\DescriptionInterface;
use GuzzleHttp\Command\Guzzle\Operation;
use GuzzleHttp\Command\Guzzle\Serializer as DefaultSerializer;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Loco\Http\Request\BodyLocation;
use Psr\Http\Message\RequestInterface;

/**
 * Override Request serializer to modify authentication mechanism
 */
class Serializer extends DefaultSerializer
{
    /**
     * @var DescriptionInterface
     */
    private $description;

    /**
     * {@inheritdoc}
     */
    public function __construct(
        DescriptionInterface $description,
        array $requestLocations = []
    ) {
        // Override Guzzle's body location as it isn't raw binary data
        $requestLocations['body'] = new BodyLocation();
        parent::__construct($description, $requestLocations);
        $this->description = $description;
    }

    /**
     * Build request from our own expansion of the endpoint's URI template. See expandPath
     *
     * @override
     *
     * @param CommandInterface $command
     *
     * @return RequestInterface
     */
    protected function createRequest(CommandInterface $command): RequestInterface
    {
        $operation = $this->description->getOperation($command->getName());
        if ($operation->getUri() === null) {
            return parent::createRequest($command);
        }

        return new Request(
            $operation->getHttpMethod() ?: 'GET',
            UriResolver::resolve($this->description->getBaseUri(), new Uri($this->expandPath($operation, $command)))
        );
    }

    /**
     * Expand path arguments, ensuring that "." and ".." are valid values.
     *
     * Dots are not normally escaped, so a segment expanding to ".." would be lost when resolved against the
     * base URI. e.g. "/api/assets/../tags/foo.json" -> "/api/tags/foo.json", which is a different endpoint.
     *
     * @param Operation $operation
     * @param CommandInterface $command
     *
     * @return string
     */
    private function expandPath(Operation $operation, CommandInterface $command)
    {
        $variables = [];
        foreach ($operation->getParams() as $name => $param) {
            if ($param->getLocation() === 'uri') {
                $value = isset($command[$name]) ? $param->filter($command[$name]) : '';
                $variables['{'.$name.'}'] = is_array($value)
                    ? implode(',', array_map('rawurlencode', $value))
                    : rawurlencode((string) $value);
            }
        }

        $segments = explode('/', strtr($operation->getUri(), $variables));
        foreach ($segments as $i => $segment) {
            if ($segment === '.' || $segment === '..') {
                $segments[$i] = str_replace('.', '%2E', $segment);
            }
        }

        return implode('/', $segments);
    }

    /**
     * Authorization header is Loco's preferred authorization method.
     * Add Authorization header to request if API key is set, unless query is explicitly configured as auth method.
     * Unset key from command to avoid sending it as a query param.
     *
     * @override
     *
     * @param CommandInterface $command
     * @param RequestInterface $request
     *
     * @return RequestInterface
     *
     * @throws \InvalidArgumentException
     */
    protected function prepareRequest(
        CommandInterface $command,
        RequestInterface $request
    ): RequestInterface {
        if ($command->offsetExists('key') === true) {
            $mode = empty($command->offsetGet('auth')) === false
                    ? $command->offsetGet('auth')
                    : 'loco';

            if ($mode !== 'query') {
                // else use Authorization header of various types
                if ($mode === 'loco') {
                    $value = 'Loco '.$command->offsetGet('key');
                    $request = $request->withHeader('Authorization', $value);
                } elseif ($mode === 'basic') {
                    $value = 'Basic '.base64_encode($command->offsetGet('key').':');
                    $request = $request->withHeader('Authorization', $value);
                } else {
                    throw new \InvalidArgumentException("Invalid auth type: {$mode}");
                }
                // avoid request sending key parameter in query string
                $command->offsetUnset('key');
            }
        }

        // Remap legacy parameters to common `data` binding on request body
        static $remap = [
            'import' => ['src' => 'data'],
            'translate' => ['translation' => 'data'],
        ];
        $name = $command->getName();
        if (isset($remap[$name])) {
            foreach ($remap[$name] as $old => $new) {
                if ($command->offsetExists($old)) {
                    $command->offsetSet($new, $command->offsetGet($old));
                    $command->offsetUnset($old);
                }
            }
        }

        return parent::prepareRequest($command, $request);
    }
}
