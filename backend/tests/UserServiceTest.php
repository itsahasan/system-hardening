<?php

/**
 * UserServiceTest — TDD unit tests for RBAC in UserService.
 *
 * Run with:  php tests/run.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\UserService;
use App\Repositories\UserRepository;

function assert_eq(mixed $expected, mixed $actual, string $label): void
{
    if ($expected === $actual) {
        echo "  ✓  $label\n";
    } else {
        echo "  ✗  $label\n";
        echo "     Expected: " . json_encode($expected) . "\n";
        echo "     Got:      " . json_encode($actual)   . "\n";
    }
}

// ── Stub UserRepository ───────────────────────────────────────
class StubUserRepository extends UserRepository
{
    private array $store = [];
    private int   $nextId = 1;

    public function __construct() {}

    public function all(): array { return array_values($this->store); }

    public function findById(int $id): ?array { return $this->store[$id] ?? null; }

    public function findByEmail(string $email): ?array
    {
        foreach ($this->store as $u) {
            if ($u['email'] === $email) return $u;
        }
        return null;
    }

    public function findByUsername(string $username): ?array
    {
        foreach ($this->store as $u) {
            if (($u['username'] ?? '') === $username) return $u;
        }
        return null;
    }

    public function emailExists(string $email): bool { return $this->findByEmail($email) !== null; }
    public function usernameExists(string $u): bool  { return $this->findByUsername($u) !== null; }

    public function create(array $data): int
    {
        $id = $this->nextId++;
        $this->store[$id] = array_merge(['id' => $id], $data);
        return $id;
    }

    public function update(int $id, array $data): bool
    {
        if (!isset($this->store[$id])) return false;
        $this->store[$id] = array_merge($this->store[$id], $data);
        return true;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->store[$id])) return false;
        unset($this->store[$id]);
        return true;
    }
}

class TestableUserService extends UserService
{
    public function __construct(StubUserRepository $repo) { $this->repo = $repo; }
}

// ─────────────────────────────────────────────────────────────
echo "\n=== UserService RBAC Tests ===\n\n";

$validUser = [
    'name'     => 'Test User',
    'email'    => 'test@example.com',
    'username' => 'testuser',
    'password' => 'secret123',
];

// ── Test 1: super_admin can create admin ──────────────────────
echo "1. super_admin creates admin\n";
$svc    = new TestableUserService(new StubUserRepository());
$result = $svc->create(array_merge($validUser, ['role' => 'admin']), 'super_admin');
assert_eq('User created', $result['message'], 'creation succeeds');
assert_eq('admin', $result['user']['role'], 'role is admin');

// ── Test 2: super_admin cannot create friends ─────────────────
echo "\n2. super_admin cannot create friends\n";
$svc    = new TestableUserService(new StubUserRepository());
$result = $svc->create(array_merge($validUser, ['role' => 'friends']), 'super_admin');
assert_eq(403, $result['code'], 'forbidden');
assert_eq('Super-admin can only create admin users', $result['error'], 'error message');

// ── Test 3: admin can create friends ─────────────────────────
echo "\n3. admin creates friends\n";
$svc    = new TestableUserService(new StubUserRepository());
$result = $svc->create(array_merge($validUser, ['role' => 'friends']), 'admin');
assert_eq('User created', $result['message'], 'creation succeeds');
assert_eq('friends', $result['user']['role'], 'role is friends');

// ── Test 4: admin cannot create admin ────────────────────────
echo "\n4. admin cannot create another admin\n";
$svc    = new TestableUserService(new StubUserRepository());
$result = $svc->create(array_merge($validUser, ['role' => 'admin']), 'admin');
assert_eq(403, $result['code'], 'forbidden');

// ── Test 5: admin cannot delete another admin ────────────────
echo "\n5. admin cannot delete admin\n";
$repo = new StubUserRepository();
$svc  = new TestableUserService($repo);
$repo->create(['name'=>'Other Admin','email'=>'a@b.com','username'=>'adm2','password'=>'x','role'=>'admin','status'=>'active']);
$result = $svc->delete(1, 'admin');
assert_eq(403, $result['code'], 'forbidden');

// ── Test 6: admin can delete friends ─────────────────────────
echo "\n6. admin can delete friends\n";
$repo = new StubUserRepository();
$svc  = new TestableUserService($repo);
$repo->create(['name'=>'Fan','email'=>'fan@b.com','username'=>'fan1','password'=>'x','role'=>'friends','status'=>'active']);
$result = $svc->delete(1, 'admin');
assert_eq('User deleted', $result['message'], 'deletion succeeds');

// ── Test 7: cannot delete super_admin ────────────────────────
echo "\n7. nobody can delete super_admin\n";
$repo = new StubUserRepository();
$svc  = new TestableUserService($repo);
$repo->create(['name'=>'SA','email'=>'sa@b.com','username'=>'sa1','password'=>'x','role'=>'super_admin','status'=>'active']);
$result = $svc->delete(1, 'super_admin');
assert_eq(403, $result['code'], 'forbidden');

// ── Test 8: duplicate email rejected ─────────────────────────
echo "\n8. duplicate email rejected\n";
$repo = new StubUserRepository();
$svc  = new TestableUserService($repo);
$svc->create(array_merge($validUser, ['role' => 'admin']), 'super_admin');
$result = $svc->create(array_merge($validUser, ['role' => 'admin', 'username' => 'other']), 'super_admin');
assert_eq(409, $result['code'], '409 conflict');
assert_eq('Email already taken', $result['error'], 'conflict message');

echo "\n";
