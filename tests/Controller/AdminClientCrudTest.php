<?php

namespace App\Tests\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AdminClientCrudTest extends WebTestCase
{
    public function testAdminUserCanCreateClient(): void
    {
        $client = static::createClient();

        $userRepository = static::getContainer()->get(UserRepository::class);
        $adminUser = $userRepository->findOneBy(['email' => 'admin@example.com']);

        self::assertNotNull($adminUser);

        $client->loginUser($adminUser);

        $client->request('GET', '/admin/clients/new');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Create new');

        $email = 'functional-' . uniqid() . '@example.com';

        $client->submitForm('Save', [
            'client[name]' => 'Functional Test Client',
            'client[email]' => $email,
            'client[companyName]' => 'Test Company',
            'client[status]' => 'active',
        ]);

        self::assertResponseRedirects('/admin/clients');

        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Functional Test Client');
        self::assertSelectorTextContains('body', $email);
    }
}