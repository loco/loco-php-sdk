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
class UnlinkPluralCommandTest extends ApiClientTestCase
{
    /**
     * Unlinks a plural form of an existing asset
     */
    public function testUnlinkPluralCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('unlinkPlural', $service);
        $model = new MockResponse('Success', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->unlinkPlural($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "Success" model');
    }
}
