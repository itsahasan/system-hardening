<?php

/**
 * ComicServiceTest — TDD unit tests for ComicService.
 *
 * Run with:  php tests/run.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\ComicService;
use App\Repositories\ComicRepository;

// ── Simple assertion helpers ──────────────────────────────────
function assert_equal(mixed $expected, mixed $actual, string $label): void
{
    if ($expected === $actual) {
        echo "  ✓  $label\n";
    } else {
        echo "  ✗  $label\n";
        echo "     Expected: " . json_encode($expected) . "\n";
        echo "     Got:      " . json_encode($actual)   . "\n";
    }
}

function assert_has_key(array $arr, string $key, string $label): void
{
    assert_equal(true, array_key_exists($key, $arr), $label);
}

// ── Stub Repository ───────────────────────────────────────────
class StubComicRepository extends ComicRepository
{
    private array $store = [];
    private int   $nextId = 1;

    public function __construct() {} // skip DB

    public function all(array $filters = []): array
    {
        $data = array_values($this->store);
        if (!empty($filters['search'])) {
            $q    = strtolower($filters['search']);
            $data = array_filter($data, fn($c) =>
                str_contains(strtolower($c['serie']), $q) ||
                str_contains(strtolower($c['title']), $q)
            );
        }
        return array_values($data);
    }

    public function findById(int $id): ?array
    {
        return $this->store[$id] ?? null;
    }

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

// ── Testable ComicService subclass ───────────────────────────
class TestableComicService extends ComicService
{
    public function __construct(StubComicRepository $repo)
    {
        $this->repo = $repo;
    }
}

// ─────────────────────────────────────────────────────────────
// Tests
// ─────────────────────────────────────────────────────────────

echo "\n=== ComicService Tests ===\n\n";

// ── Test 1: create requires serie ────────────────────────────
echo "1. create() — validation\n";
$svc    = new TestableComicService(new StubComicRepository());
$result = $svc->create(['serie' => '', 'title' => 'X'], 1);
assert_equal('Serie is required', $result['error'], 'empty serie returns error');
assert_equal(422, $result['code'], 'returns 422 status');

// ── Test 2: create succeeds with valid data ───────────────────
echo "\n2. create() — success\n";
$svc    = new TestableComicService(new StubComicRepository());
$result = $svc->create(['serie' => 'Donald Duck', 'number' => '49', 'title' => 'Test'], 1);
assert_has_key($result, 'comic', 'result has comic');
assert_equal('Donald Duck', $result['comic']['serie'], 'serie matches');

// ── Test 3: getOne returns 404 for missing comic ─────────────
echo "\n3. getOne() — not found\n";
$svc    = new TestableComicService(new StubComicRepository());
$result = $svc->getOne(999);
assert_equal('Comic not found', $result['error'], 'not found error');
assert_equal(404, $result['code'], 'returns 404');

// ── Test 4: getAll with search filter ────────────────────────
echo "\n4. getAll() — search filter\n";
$repo = new StubComicRepository();
$svc  = new TestableComicService($repo);
$svc->create(['serie' => 'Donald Duck', 'number' => '49', 'title' => 'Issue 49'], 1);
$svc->create(['serie' => 'Tom & Jerry', 'number' => 'A064', 'title' => 'Muizenvanger'], 1);
$result = $svc->getAll(['search' => 'Donald']);
assert_equal(1, count($result['comics']), 'search returns 1 result');
assert_equal('Donald Duck', $result['comics'][0]['serie'], 'correct comic found');

// ── Test 5: update returns error for missing comic ───────────
echo "\n5. update() — not found\n";
$svc    = new TestableComicService(new StubComicRepository());
$result = $svc->update(42, ['title' => 'New Title']);
assert_equal('Comic not found', $result['error'], 'not found error');

// ── Test 6: update succeeds ───────────────────────────────────
echo "\n6. update() — success\n";
$repo   = new StubComicRepository();
$svc    = new TestableComicService($repo);
$svc->create(['serie' => 'Eppo', 'number' => '35', 'title' => 'Old Title'], 1);
$result = $svc->update(1, ['title' => 'New Title']);
assert_equal('Comic updated', $result['message'], 'update message');

// ── Test 7: delete removes comic ─────────────────────────────
echo "\n7. delete() — success\n";
$repo   = new StubComicRepository();
$svc    = new TestableComicService($repo);
$svc->create(['serie' => 'Pep', 'number' => '10', 'title' => 'Issue 10'], 1);
$result = $svc->delete(1);
assert_equal('Comic deleted', $result['message'], 'delete message');
$check  = $svc->getOne(1);
assert_equal('Comic not found', $check['error'], 'comic no longer exists');

echo "\n";
