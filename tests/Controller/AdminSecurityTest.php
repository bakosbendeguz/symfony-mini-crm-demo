<?php
 
namespace App\Tests\Controller;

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
}