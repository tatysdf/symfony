<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegisterUserTest extends WebTestCase
{
    public function testSomething(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/');

        $form = $crawler->selectButton('Register')->form();

        $form['register_user[firstname]'] = 'makila';
        $form['register_user[lastname]'] = 'fobo';
        $form['register_user[email]'] = 'mfobo@example.com';
        $form['register_user[plainPassword][first]'] = 'password';
        $form['register_user[plainPassword][second]'] = 'password';

        $client->submit($form);

        $this->assertResponseRedirects('/login');

        $client->followRedirect();

        $this->assertPageContains('Votre compte a bien été créé !');
    }
}