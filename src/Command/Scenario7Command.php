<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:scenario:7',
    description: 'Scenario 7: Bulk Updates/Deletes',
)]
class Scenario7Command extends Command
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('type', InputArgument::REQUIRED, 'The type of query to use (dql or native)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Scenario 7: Bulk Updates/Deletes');

        $type = $input->getArgument('type');

        if ($type === 'dql') {
            $deletedCount = $this->userRepository->deleteInactiveUsersDql();
            $io->success("$deletedCount inactive users deleted using DQL.");
        } elseif ($type === 'native') {
            $deletedCount = $this->userRepository->deleteInactiveUsersNative();
            $io->success("$deletedCount inactive users deleted using Native SQL.");
        } else {
            $io->error('Invalid type specified. Use "dql" or "native".');
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
