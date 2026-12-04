<?php

namespace PhpPilot\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'chat',
    description: 'Starts a chat session with the copilot'
)]
class ChatCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('PhpPilot Chat');
        $output->writeln('Type your question (LLM integration coming soon).');

        return Command::SUCCESS;
    }
}