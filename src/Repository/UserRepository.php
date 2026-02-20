<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Order;
use Doctrine\ORM\Query\ResultSetMapping;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    private function createUserResultSetMapping(): ResultSetMapping
    {
        $rsm = new ResultSetMapping();
        $rsm->addEntityResult(User::class, 'u');
        $rsm->addFieldResult('u', 'id', 'id');
        $rsm->addFieldResult('u', 'name', 'name');
        $rsm->addFieldResult('u', 'email', 'email');
        $rsm->addFieldResult('u', 'is_active', 'isActive');

        return $rsm;
    }

    public function findAllDql(): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u FROM App\Entity\User u')
            ->getResult();
    }

    public function findAllNative(): array
    {
        return $this->getEntityManager()
            ->createNativeQuery('SELECT * FROM "user"', $this->createUserResultSetMapping())
            ->getResult();
    }

    public function findActiveUsersDql(): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u FROM App\Entity\User u WHERE u.isActive = :isActive')
            ->setParameter('isActive', true)
            ->getResult();
    }

    public function findActiveUsersNative(): array
    {
        return $this->getEntityManager()
            ->createNativeQuery('SELECT * FROM "user" WHERE is_active = ?', $this->createUserResultSetMapping())
            ->setParameter(1, true)
            ->getResult();
    }

    public function findUsersWithOrdersDql(): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u, o FROM App\Entity\User u JOIN u.orders o')
            ->getResult();
    }

    public function findUsersWithOrdersNative(): array
    {
        $rsm = $this->createUserResultSetMapping();
        $rsm->addJoinedEntityResult(Order::class, 'o', 'u', 'orders');
        $rsm->addFieldResult('o', 'order_id', 'id');
        $rsm->addFieldResult('o', 'created_at', 'createdAt');
        $rsm->addMetaResult('o', 'user_id', 'user');

        return $this->getEntityManager()
            ->createNativeQuery('SELECT u.*, o.id as order_id, o.created_at, o.user_id FROM "user" u JOIN "order" o ON u.id = o.user_id', $rsm)
            ->getResult();
    }

    public function countOrdersPerUserDql(): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u.name, COUNT(o.id) as order_count FROM App\Entity\User u JOIN u.orders o GROUP BY u.name')
            ->getResult();
    }

    public function countOrdersPerUserNative(): array
    {
        $rsm = new ResultSetMapping();
        $rsm->addScalarResult('name', 'name');
        $rsm->addScalarResult('order_count', 'order_count');

        return $this->getEntityManager()
            ->createNativeQuery('SELECT u.name, COUNT(o.id) as order_count FROM "user" u JOIN "order" o ON u.id = o.user_id GROUP BY u.name', $rsm)
            ->getResult();
    }

    public function findUsersWithMoreThanXOrdersDql(int $orderCount): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u FROM App\Entity\User u WHERE SIZE(u.orders) > :orderCount')
            ->setParameter('orderCount', $orderCount)
            ->getResult();
    }

    public function findUsersWithMoreThanXOrdersNative(int $orderCount): array
    {
        return $this->getEntityManager()
            ->createNativeQuery('SELECT u.* FROM "user" u WHERE (SELECT COUNT(o.id) FROM "order" o WHERE o.user_id = u.id) > ?', $this->createUserResultSetMapping())
            ->setParameter(1, $orderCount)
            ->getResult();
    }

    public function findUsersWithUpperCaseNameDql(): array
    {
        return $this->getEntityManager()
            ->createQuery("SELECT UPPER(u.name) as name FROM App\Entity\User u")
            ->getResult();
    }

    public function findUsersWithUpperCaseNameNative(): array
    {
        $rsm = new ResultSetMapping();
        $rsm->addScalarResult('name', 'name');

        return $this->getEntityManager()
            ->createNativeQuery('SELECT UPPER(name) as name FROM "user"', $rsm)
            ->getResult();
    }

    public function deleteInactiveUsersDql(): int
    {
        return $this->getEntityManager()
            ->createQuery('DELETE FROM App\Entity\User u WHERE u.isActive = :isActive')
            ->setParameter('isActive', false)
            ->execute();
    }

    public function deleteInactiveUsersNative(): int
    {
        $sql = 'DELETE FROM "user" WHERE is_active = ?';

        return $this->getEntityManager()->getConnection()->executeStatement($sql, [false]);
    }

    public function findUsersWhoOrderedProductDql(int $productId): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u FROM App\Entity\User u JOIN u.orders o JOIN o.orderItems oi WHERE oi.product = :productId')
            ->setParameter('productId', $productId)
            ->getResult();
    }

    public function findUsersWhoOrderedProductNative(int $productId): array
    {
        return $this->getEntityManager()
            ->createNativeQuery('SELECT u.* FROM "user" u JOIN "order" o ON u.id = o.user_id JOIN order_item oi ON o.id = oi.related_order_id WHERE oi.product_id = ?', $this->createUserResultSetMapping())
            ->setParameter(1, $productId)
            ->getResult();
    }

    public function findUsersWithDotComEmailDql(): array
    {
        return $this->getEntityManager()
            ->createQuery("SELECT u FROM App\Entity\User u WHERE u.email LIKE '%.com'")
            ->getResult();
    }

    public function findUsersWithDotComEmailNative(): array
    {
        return $this->getEntityManager()
            ->createNativeQuery("SELECT * FROM \"user\" WHERE email GLOB '*.com'", $this->createUserResultSetMapping())
            ->getResult();
    }

    public function calculateTotalRevenuePerUserDql(): array
    {
        return $this->getEntityManager()
            ->createQuery('SELECT u.name, SUM(p.price * oi.quantity) as total_revenue FROM App\Entity\User u JOIN u.orders o JOIN o.orderItems oi JOIN oi.product p GROUP BY u.name')
            ->getResult();
    }

    public function calculateTotalRevenuePerUserNative(): array
    {
        $rsm = new ResultSetMapping();
        $rsm->addScalarResult('name', 'name');
        $rsm->addScalarResult('total_revenue', 'total_revenue');

        return $this->getEntityManager()
            ->createNativeQuery('SELECT u.name, SUM(p.price * oi.quantity) as total_revenue FROM "user" u JOIN "order" o ON u.id = o.user_id JOIN order_item oi ON o.id = oi.related_order_id JOIN product p ON oi.product_id = p.id GROUP BY u.name', $rsm)
            ->getResult();
    }
}
