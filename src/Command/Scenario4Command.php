<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:scenario:4',
    description: 'Scenario 4: Aggregation',
)]
class Scenario4Command extends Command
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
        $io->title('Scenario 4: Aggregation');

        $io->section('DQL Results');
        $dqlResults = $this->userRepository->countOrdersPerUserDql();
        $io->table(['User Name', 'Order Count'], $dqlResults);

        $io->section('Native SQL Results');
        $nativeSqlResults = $this->userRepository->countOrdersPerUserNative();
        $io->table(['User Name', 'Order Count'], $nativeSqlResults);

        $io->success('Scenario 4 completed.');

        return Command::SUCCESS;
    }
}
