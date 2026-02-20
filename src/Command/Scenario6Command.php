<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:scenario:6',
    description: 'Scenario 6: Using Functions',
)]
class Scenario6Command extends Command
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Scenario 6: Using Functions');

        $io->section('DQL Results');
        $dqlResults = $this->userRepository->findUsersWithUpperCaseNameDql();
        $io->table(['Name'], $dqlResults);

        $io->section('Native SQL Results');
        $nativeSqlResults = $this->userRepository->findUsersWithUpperCaseNameNative();
        $io->table(['Name'], $nativeSqlResults);

        $io->success('Scenario 6 completed.');

        return Command::SUCCESS;
    }
}
