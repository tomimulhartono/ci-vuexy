<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 't_user';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = ['password'];

    /**
     * Verify credentials. Passwords are stored with password_hash(); legacy
     * MD5 hashes are accepted once and transparently upgraded.
     *
     * @return array<string, mixed>|null
     */
    public function attempt(string $username, string $password): ?array
    {
        $user = $this->select('id, nama, email, password, user_status')
            ->where('username', $username)
            ->first();

        if ($user === null) {
            // Samakan waktu respons agar username tidak bisa ditebak lewat timing.
            password_verify($password, '$2y$12$usesomesillystringforsaltusesomesillystringfor');

            return null;
        }

        $hash = (string) $user['password'];
        $valid = false;

        if (password_get_info($hash)['algo'] !== null) {
            $valid = password_verify($password, $hash);
        } elseif (strlen($hash) === 32 && hash_equals($hash, md5($password))) {
            $valid = true;
        }

        // Disabled accounts (user_status = 0) must not sign in, even with the right password.
        if (! $valid || (int) $user['user_status'] !== 1) {
            return null;
        }

        if (password_get_info($hash)['algo'] === null || password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $this->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        unset($user['password']);

        return $user;
    }
}
