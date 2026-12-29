<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         1.2.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Test\TestCase\Controller;

use App\Model\Entity\User;
use Cake\Core\Configure;
use Cake\TestSuite\Constraint\Response\StatusCode;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * PagesControllerTest class
 *
 * @uses \App\Controller\PagesController
 */
class PagesControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Log in as a user that only exists for these tests
     *
     * @return void
     */
    private function login(): void
    {
        // The logged in user is loaded from the database on every request
        $users = $this->fetchTable('Users');
        $users->deleteAll(['id' => 1]);
        $user = new User(['id' => 1, 'username' => 'pages', 'password' => 'x', 'name' => 'Pages', 'access_level' => 30,
            'language' => 'eng', 'country' => 'us', 'email' => 'pages@example.com'], ['guard' => false]);
        $users->saveOrFail($user, ['validate' => false]);
        $this->session(['AuthUserId' => 1]);
    }

    protected function tearDown(): void
    {
        $this->fetchTable('Users')->deleteAll(['id' => 1]);
        parent::tearDown();
    }

    /**
     * Visitors are sent to the login page
     *
     * @return void
     */
    public function testVisitorIsSentToLogin()
    {
        $this->get('/pages/home');
        $this->assertRedirectContains('/users/login');
    }

    /**
     * Test that missing template renders 404 page in production
     *
     * @return void
     */
    public function testMissingTemplate()
    {
        Configure::write('debug', false);
        $this->login();
        $this->get('/pages/display/not_existing');

        $this->assertResponseCode(404);
        $this->assertResponseContains('Error');
    }

    /**
     * Test that missing template in debug mode renders missing_template error page
     *
     * @return void
     */
    public function testMissingTemplateInDebug()
    {
        Configure::write('debug', true);
        $this->login();
        $this->get('/pages/display/not_existing');

        $this->assertResponseCode(500);
        $this->assertResponseContains('Missing Template');
        $this->assertResponseContains('not_existing.php');
    }

    /**
     * Test directory traversal protection
     *
     * @return void
     */
    public function testDirectoryTraversalProtection()
    {
        $this->login();
        $this->get('/pages/display/../Layout/ajax');
        $this->assertResponseCode(403);
        $this->assertResponseContains('Forbidden');
    }

    /**
     * Test that CSRF protection is applied to page rendering.
     *
     * @return void
     */
    public function testCsrfAppliedError()
    {
        $this->post('/pages/home', ['hello' => 'world']);

        $this->assertResponseCode(403);
        $this->assertResponseContains('CSRF');
    }

    /**
     * Test that CSRF protection is applied to page rendering.
     *
     * @return void
     */
    public function testCsrfAppliedOk()
    {
        $this->enableCsrfToken();
        $this->post('/pages/home', ['hello' => 'world']);

        $this->assertThat(403, $this->logicalNot(new StatusCode($this->_response)));
        $this->assertResponseNotContains('CSRF');
    }
}
