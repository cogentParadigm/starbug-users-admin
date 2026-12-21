<?php
namespace Starbug\Users\Admin\Tests\Acceptance\Admin;

use DI\Attribute\Inject;
use Starbug\Db\Testing\WebDatabaseTestCase;
use Starbug\Testing\Attribute\Bind;
use Starbug\Testing\Attribute\Fixture;
use Starbug\Testing\BrowserDriver;
use Starbug\Testing\WebDriverInterface;
use Starbug\Users\Admin\Tests\Acceptance\Traits\UserManagementCrudTestCases;
use Starbug\Users\Admin\Tests\Domain\UserManagement;
use Starbug\Users\Tests\Domain\Authentication;

/**
 * Browser-based acceptance tests for user management.
 *
 * Runs the shared CRUD cases through JavaScript in Chromium.
 */
#[Bind(WebDriverInterface::class, BrowserDriver::class)]
#[Fixture('app/fixtures/db/reset.yml')]
class UserManagementBrowserTest extends WebDatabaseTestCase {
  use UserManagementCrudTestCases;

  #[Inject]
  protected Authentication $auth;

  #[Inject]
  protected UserManagement $users;

  protected function setUp(): void {
    parent::setUp();
    $this->auth->login('root', 'Mz2&cssMy@9tclan');
  }
}
