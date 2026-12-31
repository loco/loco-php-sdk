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
class GetTagsCommandTest extends ApiClientTestCase
{
    /**
     * Get project tags
     */
    public function testGetTagsCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('getTags', $service);
        $model = new MockResponse('TagList', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->getTags($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "TagList" model');
    }
}
