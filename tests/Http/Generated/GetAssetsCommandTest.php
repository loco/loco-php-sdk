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
class GetAssetsCommandTest extends ApiClientTestCase
{
    /**
     * List all translatable assets in your project
     */
    public function testGetAssetsCommandSuccess()
    {
        $service = $this->getServiceDescription();
        $query = new MockRequest('getAssets', $service);
        $model = new MockResponse('AssetList', $service);

        $client = $this->getClientWithMockedResponse(
            [ 'base_uri' => 'https://example.com/api' ],
            $model->toArray()
        );

        $result = $client->getAssets($query->toArray());
        $this->assertInstanceOf($model->getResponseClass(), $result, 'Bad class for "AssetList" model');
    }
}
