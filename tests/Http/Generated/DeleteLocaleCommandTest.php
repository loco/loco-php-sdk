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
class DeleteLocaleCommandTest extends ApiClientTestCase
{
    /**
     * Delete a project locale
     */
    public function testDeleteLocaleCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('deleteLocale', $service);
        $model = new MockResponse('Success', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->deleteLocale($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "Success" model');
    }
}
