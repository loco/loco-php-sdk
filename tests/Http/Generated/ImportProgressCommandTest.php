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
class ImportProgressCommandTest extends ApiClientTestCase
{
    /**
     * Check the progress of an asynchronous import
     */
    public function testImportProgressCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('importProgress', $service);
        $model = new MockResponse('AsyncProgress', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->importProgress($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "AsyncProgress" model');
    }
}
