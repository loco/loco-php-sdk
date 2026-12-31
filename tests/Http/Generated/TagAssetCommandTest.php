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
class TagAssetCommandTest extends ApiClientTestCase
{
    /**
     * Tag an asset
     */
    public function testTagAssetCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('tagAsset', $service);
        $model = new MockResponse('Asset', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->tagAsset($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "Asset" model');
    }
}
