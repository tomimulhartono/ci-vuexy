<?php

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class UserModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = false;

    protected function setUp(): void
    {
        parent::setUp();

        $forge = \Config\Database::forge('tests');
        $forge->dropTable('t_user', true);
        $forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'username'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'password'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'user_status' => ['type' => 'INTEGER', 'default' => 1],
        ])->addPrimaryKey('id')->createTable('t_user');

        $this->db->table('t_user')->insertBatch([
            ['username' => 'active', 'password' => password_hash('secret-pass', PASSWORD_DEFAULT), 'nama' => 'A', 'email' => 'a@x.test', 'user_status' => 1],
            ['username' => 'disabled', 'password' => password_hash('secret-pass', PASSWORD_DEFAULT), 'nama' => 'D', 'email' => 'd@x.test', 'user_status' => 0],
            ['username' => 'legacy', 'password' => md5('old-pass'), 'nama' => 'L', 'email' => 'l@x.test', 'user_status' => 1],
        ]);
    }

    public function testActiveUserCanLogIn(): void
    {
        $user = model(UserModel::class)->attempt('active', 'secret-pass');

        $this->assertNotNull($user);
        $this->assertArrayNotHasKey('password', $user);
    }

    public function testDisabledUserCannotLogIn(): void
    {
        $this->assertNull(model(UserModel::class)->attempt('disabled', 'secret-pass'));
    }

    public function testWrongPasswordIsRejected(): void
    {
        $this->assertNull(model(UserModel::class)->attempt('active', 'nope'));
    }

    public function testLegacyMd5HashIsUpgradedOnLogin(): void
    {
        $this->assertNotNull(model(UserModel::class)->attempt('legacy', 'old-pass'));

        $hash = $this->db->table('t_user')->where('username', 'legacy')->get()->getRow()->password;
        $this->assertNotNull(password_get_info($hash)['algo']);
    }
}
