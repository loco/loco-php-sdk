<?php

namespace Loco\Tests\Http\Result;

use GuzzleHttp\Command\Exception\CommandException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Loco\Console\Command\Command;
use Loco\Http\Result\RawResult;
use Loco\Tests\Http\ApiClientTestCase;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Component\Console\Output\BufferedOutput;

/**
 * Tests results that hold a raw response body.
 */
#[Group('client')]
class RawResultTest extends ApiClientTestCase
{
    public function testEmptyResponseThrowsCommandException()
    {
        $client = self::getClient([
            'httpHandlerStack' => MockHandler::createWithMiddleware([new Response(204)]),
        ]);
        $this->expectException(CommandException::class);
        $this->expectExceptionMessage('Response contains no data');
        $client->exportLocale(['ext' => 'json', 'locale' => 'en']);
    }

    public function testConsoleShowsRawBody()
    {
        $command = new class ('test') extends Command {
            public function show($result, $output)
            {
                $this->showResult($result, $output);
            }
        };
        $output = new BufferedOutput();
        $command->show(RawResult::fromResponse(new Response(200, [], '{"foo":"bar"}')), $output);
        $this->assertSame('{"foo":"bar"}', trim($output->fetch()));
    }
}
