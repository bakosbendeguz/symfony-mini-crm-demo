<?php

namespace App\Tests\Controller;

use App\Entity\Client;
use App\Repository\ClientRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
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
        self::assertSelectorTextContains('h1', 'Create client');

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

    public function testAdminUserCanEditClient(): void
    {
        $client = static::createClient();

        $userRepository = static::getContainer()->get(UserRepository::class);
        $adminUser = $userRepository->findOneBy(['email' => 'admin@example.com']);

        self::assertNotNull($adminUser);

        $entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $clientEntity = new Client();
        $clientEntity->setName('Client Before Edit');
        $clientEntity->setEmail('before-edit-' . uniqid() . '@example.com');
        $clientEntity->setCompanyName('Original Company');
        $clientEntity->setStatus('new');

        $entityManager->persist($clientEntity);
        $entityManager->flush();

        $clientId = $clientEntity->getId();

        $client->loginUser($adminUser);
        $client->request('GET', '/admin/clients/' . $clientId . '/edit');

        self::assertResponseIsSuccessful('/admin/clients');
        self::assertSelectorTextContains('h1', 'Edit');

        $updatedEmail = 'after.edit' . uniqid() . '@example.com';

        $crawler = $client->submitForm('Update', [
            'client[name]' => 'Client After Edit',
            'client[email]' => $updatedEmail,
            'client[companyName]' => 'Updated Company',
            'client[status]' => 'active',
        ]);

        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Client After Edit');

        $updatedClient = static::getContainer()
            ->get(ClientRepository::class)
            ->find($clientId);

        self::assertNotNull($updatedClient);
        self::assertSame('Client After Edit', $updatedClient->getName());
        self::assertSame('active', $updatedClient->getStatus());
        self::assertNotNull($updatedClient->getUpdatedAt());
    }

    public function testAdminUserCanDeleteClient(): void
    {
        $client = static::createClient();

        $userRepository = static::getContainer()->get(UserRepository::class);
        $adminUser = $userRepository->findOneBy([
            'email' => 'admin@example.com',
        ]);

        self::assertNotNull($adminUser);

        $entityManager = static::getContainer()->get(
            EntityManagerInterface::class
        );

        $suffix = uniqid();

        $clientEntity = new Client();
        $clientEntity->setName('Client To Delete ' . $suffix);
        $clientEntity->setEmail('delete-' . $suffix . '@example.com');
        $clientEntity->setCompanyName('Delete Company');
        $clientEntity->setStatus('archived');

        $entityManager->persist($clientEntity);
        $entityManager->flush();

        $clientId = $clientEntity->getId();
        $clientEmail = $clientEntity->getEmail();

        $client->loginUser($adminUser);

        $client->request(
            'GET',
            '/admin/clients/' . $clientId . '/edit'
        );

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('button.btn-outline-danger', 'Delete client');

        $client->submitForm('Delete client');

        self::assertResponseRedirects('/admin/clients');

        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertSelectorTextNotContains('body', $clientEmail);

        $deletedClient = static::getContainer()
            ->get(ClientRepository::class)
            ->find($clientId);

        self::assertNull($deletedClient);
    }
}