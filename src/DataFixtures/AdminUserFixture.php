<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminUserFixture extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $AdminUser = new User();
        $AdminUser->setEmail('admin@example.com');
        $AdminUser->setRoles(['ROLE_ADMIN']);
        $AdminUser->setPassword(
            $this->passwordHasher->hashPassword($AdminUser, 'admin123')
        );

        $regularUser = new User();
        $regularUser->setEmail('user@example.com');
        $regularUser->setRoles(['ROLE_USER']);
        $regularUser->setPassword(
            $this->passwordHasher->hashPassword($regularUser, 'user123')
        );

        $manager->persist($AdminUser);
        $manager->persist($regularUser);
        $manager->flush();
    }
}