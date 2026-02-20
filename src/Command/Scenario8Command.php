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
    name: 'app:scenario:8',
    description: 'Scenario 8: Complex Joins and Conditions',
)]
class Scenario8Command extends Command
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
            ->addArgument('productId', InputArgument::REQUIRED, 'The product id for Complex Joins and Conditions');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Scenario 8: Complex Joins and Conditions');

        $productId = $input->getArgument('productId');

        $io->section('DQL Results');
        $dqlUsers = $this->userRepository->findUsersWhoOrderedProductDql($productId);
        $dqlData = array_map(fn($user) => [$user->getId(), $user->getName(), $user->getEmail(), $user->isActive() ? 'Yes' : 'No'], $dqlUsers);
        $io->table(['ID', 'Name', 'Email', 'Active'], $dqlData);

        $io->section('Native SQL Results');
        $nativeSqlUsers = $this->userRepository->findUsersWhoOrderedProductNative($productId);
        $nativeSqlData = array_map(fn($user) => [$user->getId(), $user->getName(), $user->getEmail(), $user->isActive() ? 'Yes' : 'No'], $nativeSqlUsers);
        $io->table(['ID', 'Name', 'Email', 'Active'], $nativeSqlData);

        $io->success('Scenario 8 completed.');

        return Command::SUCCESS;
    }
}
