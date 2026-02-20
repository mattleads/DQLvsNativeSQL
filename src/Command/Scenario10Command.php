<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:scenario:10',
    description: 'Scenario 10: Performance-Critical Queries',
)]
class Scenario10Command extends Command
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
        $io->title('Scenario 10: Performance-Critical Queries');

        $io->section('DQL Results');
        $dqlResults = $this->userRepository->calculateTotalRevenuePerUserDql();
        $io->table(['User Name', 'Total Revenue'], $dqlResults);

        $io->section('Native SQL Results');
        $nativeSqlResults = $this->userRepository->calculateTotalRevenuePerUserNative();
        $io->table(['User Name', 'Total Revenue'], $nativeSqlResults);

        $io->success('Scenario 10 completed.');

        return Command::SUCCESS;
    }
}
