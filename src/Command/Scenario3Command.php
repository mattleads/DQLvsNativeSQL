<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:scenario:3',
    description: 'Scenario 3: Joins',
)]
class Scenario3Command extends Command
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
        $io->title('Scenario 3: Joins');

        $io->section('DQL Results');
        $dqlUsers = $this->userRepository->findUsersWithOrdersDql();
        $dqlData = [];
        foreach ($dqlUsers as $user) {
            foreach ($user->getOrders() as $order) {
                $dqlData[] = [$user->getId(), $user->getName(), $order->getId(), $order->getCreatedAt()->format('Y-m-d H:i:s')];
            }
        }
        $io->table(['User ID', 'User Name', 'Order ID', 'Order Date'], $dqlData);

        $io->section('Native SQL Results');
        $nativeSqlUsers = $this->userRepository->findUsersWithOrdersNative();
        $nativeSqlData = [];
        foreach ($nativeSqlUsers as $user) {
            foreach ($user->getOrders() as $order) {
                $nativeSqlData[] = [$user->getId(), $user->getName(), $order->getId(), $order->getCreatedAt()->format('Y-m-d H:i:s')];
            }
        }
        $io->table(['User ID', 'User Name', 'Order ID', 'Order Date'], $nativeSqlData);

        $io->success('Scenario 3 completed.');

        return Command::SUCCESS;
    }
}
