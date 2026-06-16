<?php

namespace App\Tests\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AdminSecurityTest extends WebTestCase
{
    public function testLoginPageIsAccessible(): void
    {
        $client = static::createClient();

        $client->request('GET', '/login');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form');
    }

    public function testAnonymousUserIsRedirectedFromAdminClientsToLogin(): void
    {
        $client = static::createClient();

        $client->request('GET', '/admin/clients');

        self::assertResponseRedirects('/login');
    }

    public function testAdminUserCanAccessAdminClients(): void
    {
        $client = static::createClient();

        $userRepository = static::getContainer()->get(UserRepository::class);
        $adminUser = $userRepository->findOneBy(['email' => 'admin@example.com']);

        self::assertNotNull($adminUser);

        $client->loginUser($adminUser);
        $client->request('GET', '/admin/clients');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Clients');
    }

    public function testNonAdminUserCannotACcessAdminClients(): void
    {
        $client = static::createClient();

        $userRepository = static::getContainer()->get(UserRepository::class);
        $regularUser = $userRepository->findOneBy([
            'email' => 'user@example.com',
        ]);

        self::assertNotNull($regularUser);

        $client->loginUser($regularUser);
        $client->request('GET', '/admin/clients');

        self::assertResponseStatusCodeSame(403);
    }
}
