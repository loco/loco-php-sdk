<?php

namespace Loco\Tests\Http\Generated;

use Loco\Tests\Http\ApiClientTestCase;
use Loco\Tests\Http\Model\MockRequest;
use Loco\Tests\Http\Model\MockResponse;
use PHPUnit\Framework\Attributes\Group;

/**
 * Auto-generated Loco API command test.
 *
 * DO NOT EDIT
 */
#[Group('built')]
class AuthVerifyCommandTest extends ApiClientTestCase
{
    /**
     * Verify an API project key
     */
    public function testAuthVerifyCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('authVerify', $service);
        $model = new MockResponse('Credentials', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->authVerify($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "Credentials" model');
    }
}
