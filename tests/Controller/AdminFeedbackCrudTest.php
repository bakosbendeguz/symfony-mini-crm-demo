<?php

namespace App\Tests\Controller;

use App\Entity\Client;
use App\Entity\Feedback;
use App\Repository\ClientRepository;
use App\Repository\FeedbackRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AdminFeedbackCrudTest extends WebTestCase
{
    public function testAdminUserCanCreateFeedback(): void
    {
        $client = static::createClient();

        $this->loginAsAdmin($client);

        $crmClient = $this->createCrmClient(
            'Feedback Create Client',
            'feedback-create@example.com'
        );

        $message = 'Excellent onboarding experience ' . uniqid();

        $client->request('GET', '/admin/feedbacks/new');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Create feedback');

        $client->submitForm('Save', [
            'feedback[client]' => (string) $crmClient->getId(),
            'feedback[rating]' => '5',
            'feedback[message]' => $message,
        ]);

        self::assertResponseRedirects('/admin/feedbacks');

        $client->followRedirect();

        self::assertSelectorTextContains('h1', 'Feedbacks');
        self::assertAnySelectorTextContains('body', 'Feedback Create Client');
        self::assertAnySelectorTextContains('body', $message);
        self::assertAnySelectorTextContains('body', '5 / 5');

        $feedback = static::getContainer()
            ->get(FeedbackRepository::class)
            ->findOneBy([
                'message' => $message,
                'client' => $crmClient,
            ]);

        self::assertNotNull($feedback);
        self::assertSame(5, $feedback->getRating());
        self::assertSame($crmClient->getId(), $feedback->getClient()->getId());
    }

    public function testAdminUserCanEditFeedback(): void
    {
        $client = static::createClient();

        $this->loginAsAdmin($client);

        $crmClient = $this->createCrmClient(
            'Feedback Edit Client',
            'feedback-edit@example.com'
        );

        $feedback = $this->createFeedback(
            $crmClient,
            'Original feedback message.',
            2
        );

        $client->request(
            'GET',
            sprintf('/admin/feedbacks/%d/edit', $feedback->getId())
        );

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Edit feedback');

        $client->submitForm('Update', [
            'feedback[client]' => (string) $crmClient->getId(),
            'feedback[rating]' => 4,
            'feedback[message]' => 'Updated feedback message.',
        ]);

        self::assertResponseRedirects('/admin/feedbacks');

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);
        $entityManager->clear();

        $updatedFeedback = static::getContainer()
            ->get(FeedbackRepository::class)
            ->find($feedback->getId());

        self::assertNotNull($updatedFeedback);
        self::assertSame('Updated feedback message.', $updatedFeedback->getMessage());
        self::assertSame(4, $updatedFeedback->getRating());
        self::assertSame($crmClient->getId(), $updatedFeedback->getClient()->getId());
    }

    public function testAdminUserCanDeleteFeedback(): void
    {
        $client = static::createClient();

        $this->loginAsAdmin($client);

        $crmClient = static::createCrmClient(
            'Feedback Delete Client',
            'feedback-delete@example.com'
        );

        $feedback = $this->createFeedback(
            $crmClient,
            'Feedback scheduled for deletion.',
            3
        );

        $client->request(
            'GET',
            sprintf('/admin/feedbacks/%d', $feedback->getId())
        );

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Feedback details');
        self::assertSelectorTextContains(
            'button.btn-outline-danger',
            'Delete feedback'
        );

        $client->submitForm('Delete feedback');

        self::assertResponseRedirects('/admin/feedbacks');

        $client->followRedirect();

        self::assertAnySelectorTextNotContains(
            'body',
            'Feedback scheduled for deletion.'
        );

        $deletedFeedback = static::getContainer()
            ->get(FeedbackRepository::class)
            ->find($feedback->getId());

        self::assertNull($deletedFeedback);
    }

    public function testCreatedFeedbackBelongsToClient(): void
    {
        $client = static::createClient();

        $this->loginAsAdmin($client);

        $crmClient =  $this->createCrmClient(
            'Feedback Relation Client',
            'feedback-relation@example.com'
        );

        $client->request('GET', '/admin/feedbacks/new');

        $client->submitForm('Save', [
            'feedback[client]' => (string) $crmClient->getId(),
            'feedback[rating]' => '5',
            'feedback[message]' => 'Relationship check feedback.',
        ]);

        self::assertResponseRedirects('/admin/feedbacks');

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);
        $entityManager->clear();

        $storedClient = static::getContainer()
            ->get(ClientRepository::class)
            ->find($crmClient->getId());

        self::assertNotNull($storedClient);
        self::assertCount(1, $storedClient->getFeedbacks());

        $storedFeedback = $storedClient->getFeedbacks()->first();

        self::assertInstanceOf(Feedback::class, $storedFeedback);
        self::assertSame('Relationship check feedback.', $storedFeedback->getMessage());
        self::assertSame(5, $storedFeedback->getRating());
    }

    private function loginAsAdmin($client): void
    {
        $adminUser = static::getContainer()
            ->get(UserRepository::class)
            ->findOneBy([
                'email' => 'admin@example.com',
            ]);

            self::assertNotNull($adminUser);

            $client->loginUser($adminUser);
    }

    private function createCrmClient(string $name, string $email): Client
    {
        $crmClient = new Client();
        $crmClient->setName($name);
        $crmClient->setEmail($email);
        $crmClient->setCompanyName('Test Company');
        $crmClient->setStatus('active');

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);

        $entityManager->persist($crmClient);
        $entityManager->flush();

        return $crmClient;
    }

    private function createFeedback(
        Client $crmClient,
        string $message,
        int $rating
    ): Feedback {
        $feedback = new Feedback();
        $feedback->setClient($crmClient);
        $feedback->setMessage($message);
        $feedback->setRating($rating);

        $entityManager = static::getContainer()
            ->get(EntityManagerInterface::class);

            $entityManager->persist($feedback);
            $entityManager->flush();

            return $feedback;
    }
}