<?php

namespace PhpPilot\Command;

use PhpPilot\Llm\LlmClient;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'chat',
    description: 'Starts a chat session with the copilot'
)]
class ChatCommand extends Command
{
    protected function configure(): void
    {
        $this->addArgument('prompt', InputArgument::REQUIRED, 'The prompt to send to the LLM');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $prompt = $input->getArgument('prompt');
        $output->writeln('<info>Sending prompt to PhpPilot...</info>');

        try {
            $client = new LlmClient();
            $response = $client->chat($prompt);
            $output->writeln('');
            $output->writeln($response);
        } catch (\RuntimeException $e) {
            $output->writeln('<error>Error: ' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}