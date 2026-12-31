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
class DeleteTagCommandTest extends ApiClientTestCase
{
    /**
     * Delete an existing tag
     */
    public function testDeleteTagCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('deleteTag', $service);
        $model = new MockResponse('Success', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->deleteTag($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "Success" model');
    }
}
