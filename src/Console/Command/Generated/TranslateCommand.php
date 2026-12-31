<?php

namespace Loco\Console\Command\Generated;

use Loco\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

/**
 * Auto-generated Loco API console command.
 */
class TranslateCommand extends Command
{
    /**
     * Configure loco:translate command
     *
     * @internal
     * @throws \Symfony\Component\Console\Exception\InvalidArgumentException
     */
    protected function configure(): void
    {
        $this
            ->setName('loco:translate')
            ->setMethod('translate')
            ->setDescription('Add a new translation in a given locale')
            ->addOption('data', '', InputOption::VALUE_REQUIRED, 'Raw value of new translation. Sending empty marks as \'untranslated\'', null)
            ->addArgument('id', InputArgument::REQUIRED, 'Asset ID', null)
            ->addArgument('locale', InputArgument::REQUIRED, 'Locale short code, or language tag', null)
        ;
        parent::configure();
    }
}
