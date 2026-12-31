<?php

namespace Loco\Tests\Http;

use PHPUnit\Framework\Attributes\Group;

/**
 * Tests construction of endpoint URLs from path arguments.
 */
#[Group('client')]
class SerializerTest extends ApiClientTestCase
{
    /**
     * Call a method against a mocked response, and check the single request sent
     */
    private function assertRequestSent(string $expected, string $method, array $args): void
    {
        $history = new \ArrayObject();
        $client = $this->getClientWithMockedResponse(
            ['validate_response' => false],
            ['status' => 200, 'message' => 'OK'],
            200,
            $history
        );
        $client->$method($args);
        $this->assertCount(1, $history);
        $request = $history[0]['request'];
        $this->assertSame($expected, $request->getMethod().' '.$request->getUri()->getPath());
    }

    /**
     * An asset ID of ".." must not turn "untag this asset" into "delete this tag from the project",
     * by resolving /api/assets/../tags/foo.json to /api/tags/foo.json
     */
    public function testUntagAssetCannotTraverseToDeleteTag(): void
    {
        $this->assertRequestSent(
            'DELETE /api/assets/%2E%2E/tags/foo.json',
            'untagAsset',
            ['id' => '..', 'tag' => 'foo']
        );
    }

    /**
     * A single dot would otherwise be dropped, making "flag" look like a locale
     */
    public function testSingleDotSegmentIsEscaped(): void
    {
        $this->assertRequestSent(
            'DELETE /api/translations/%2E/fr/flag',
            'unflagTranslation',
            ['id' => '.', 'locale' => 'fr']
        );
    }

    public function testDotsAreOnlyEscapedWhenWholeSegment(): void
    {
        $this->assertRequestSent('GET /api/assets/...json', 'getAsset', ['id' => '..']);
        $this->assertRequestSent('GET /api/assets/foo.bar.json', 'getAsset', ['id' => 'foo.bar']);
    }

    public function testReservedCharactersAreEscapedOnce(): void
    {
        $this->assertRequestSent('GET /api/assets/..%2F%252E%3F%23.json', 'getAsset', ['id' => '../%2E?#']);
    }
}
