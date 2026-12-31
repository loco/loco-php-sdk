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
class ExportArchiveCommandTest extends ApiClientTestCase
{
    /**
     * Export all locales to a zip archive
     */
    public function testExportArchiveCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('exportArchive', $service);
        $model = new MockResponse('ZipResult', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->exportArchive($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "ZipResult" model');
    }
}
