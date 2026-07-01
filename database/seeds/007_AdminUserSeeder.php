<?php

declare(strict_types=1);

use App\Helpers\PasswordHelper;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Core\Seeder\Seeder;

class AdminUserSeeder extends Seeder
{
  public function run(): void
  {
    $roles = new RoleRepository();
    $users = new UserRepository();

    $superAdmin = $roles->findBySlug('super-admin');
    if (!$superAdmin) {
      echo "  Skipped: super-admin role not found.\n";
      return;
    }

    $email = 'admin@workplanner.local';
    if ($users->findByEmail($email)) {
      echo "  Skipped: admin user already exists.\n";
      return;
    }

    $users->create([
      'name' => 'Super Administrator',
      'email' => $email,
      'password' => PasswordHelper::hash('Password123!'),
      'role_id' => (int) $superAdmin['id'],
      'is_active' => 1,
    ]);

    echo "  Created admin: {$email} / Password123!\n";
  }
}
