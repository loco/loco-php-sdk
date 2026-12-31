<?php

namespace Loco\Console\Command\Generated;

use Loco\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

/**
 * Auto-generated Loco API console command.
 */
class GetTagsCommand extends Command
{
    /**
     * Configure loco:get:tags command
     *
     * @internal
     * @throws \Symfony\Component\Console\Exception\InvalidArgumentException
     */
    protected function configure(): void
    {
        $this
            ->setName('loco:get:tags')
            ->setMethod('getTags')
            ->setDescription('Get project tags')
        ;
        parent::configure();
    }
}
