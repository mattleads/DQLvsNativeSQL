<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:scenario:9',
    description: 'Scenario 9: Vendor-Specific Features',
)]

class Scenario9Command extends Command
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
        $io->title('Scenario 9: Vendor-Specific Features');

        $io->section('DQL Results');
        $dqlUsers = $this->userRepository->findUsersWithDotComEmailDql();
        $dqlData = array_map(fn($user) => [$user->getId(), $user->getName(), $user->getEmail(), $user->isActive() ? 'Yes' : 'No'], $dqlUsers);
        $io->table(['ID', 'Name', 'Email', 'Active'], $dqlData);

        $io->section('Native SQL Results');
        $nativeSqlUsers = $this->userRepository->findUsersWithDotComEmailNative();
        $nativeSqlData = array_map(fn($user) => [$user->getId(), $user->getName(), $user->getEmail(), $user->isActive() ? 'Yes' : 'No'], $nativeSqlUsers);
        $io->table(['ID', 'Name', 'Email', 'Active'], $nativeSqlData);

        $io->success('Scenario 9 completed.');

        return Command::SUCCESS;
    }
}
