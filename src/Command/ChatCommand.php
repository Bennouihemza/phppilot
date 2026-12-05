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
        $this->addArgument(
            'prompt',
            InputArgument::OPTIONAL,
            'The prompt to send to the LLM (omit for interactive mode)'
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $client = new LlmClient();
        $prompt = $input->getArgument('prompt');

        // Single-shot mode: a prompt was provided as an argument
        if ($prompt !== null) {
            return $this->handleSinglePrompt($client, $prompt, $output);
        }

        // Interactive mode: no prompt provided
        return $this->handleInteractive($client, $output);
    }

    private function handleSinglePrompt(LlmClient $client, string $prompt, OutputInterface $output): int
    {
        $output->writeln('<info>Sending prompt to PhpPilot...</info>');

        try {
            $response = $client->chat($prompt);
            $output->writeln('');
            $output->writeln($response);
        } catch (\RuntimeException $e) {
            $output->writeln('<error>Error: ' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function handleInteractive(LlmClient $client, OutputInterface $output): int
    {
        $output->writeln('<info>PhpPilot Interactive Chat</info>');
        $output->writeln('Type your message. Type "exit" or "quit" to leave.');
        $output->writeln('');

        while (true) {
            $line = readline('You: ');

            if ($line === false) {
                break;
            }

            $line = trim($line);

            if ($line === '') {
                continue;
            }

            if (in_array(strtolower($line), ['exit', 'quit'], true)) {
                $output->writeln('Goodbye!');
                break;
            }

            try {
                $output->writeln('<comment>PhpPilot is thinking...</comment>');
                $response = $client->chat($line);
                $output->writeln('');
                $output->writeln('<info>PhpPilot:</info> ' . $response);
                $output->writeln('');
            } catch (\RuntimeException $e) {
                $output->writeln('<error>Error: ' . $e->getMessage() . '</error>');
            }
        }

        return Command::SUCCESS;
    }
}