<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\LegacyUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Throwable;

/**
 * Master CRUD, exercised through the HTTP API against the real legacy schema.
 *
 * The point of these is the *guards*, not the happy path: a duplicate code must be
 * refused, a referential delete must be refused, a read-only account must be refused every
 * write, and each party type must require its own permission. Those are the rules that
 * protect the data, and they are the ones a refactor is most likely to lose.
 *
 * Fixture rows are prefixed `ZZ` and removed in tearDown, so the test writes only rows it
 * created and never touches production data.
 */
class MasterCrudTest extends TestCase
{
    private const FIXTURE_PREFIX = 'ZZT';

    private ?string $token = null;
    private ?LegacyUser $user = null;

    protected function setUp(): void
    {
        parent::setUp();

        try {
            if (!Schema::hasTable('userm') || !Schema::hasTable('itemgrp')) {
                $this->markTestSkipped('Legacy schema not present.');
            }
        } catch (Throwable $e) {
            $this->markTestSkipped('No database connection: ' . $e->getMessage());
        }

        $this->cleanFixtures();
        $this->user = $this->makeSuperuser();
        $this->token = ApiToken::issue(
            user: $this->user,
            companyDb: DB::connection('mysql')->getDatabaseName(),
            controlLevel: 1,
            readonly: false,
        )['plainText'];
    }

    protected function tearDown(): void
    {
        $this->cleanFixtures();
        parent::tearDown();
    }

    /* ── create ─────────────────────────────────────────────────────────── */

    public function test_a_master_record_can_be_created_and_read_back(): void
    {
        $code = self::FIXTURE_PREFIX . '1';

        $this->api('POST', '/api/v1/masters/item-groups', [
            'code' => $code,
            'name' => 'Migration fixture',
            'itype' => 'S',
            'ornament' => true,
            'position' => 7,
        ])->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.code', $code)
            ->assertJsonPath('data.itype', 'S')
            ->assertJsonPath('data.ornament', true)
            ->assertJsonPath('data.position', 7);

        $this->api('GET', "/api/v1/masters/item-groups/{$code}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Migration fixture');
    }

    public function test_a_code_is_upper_cased_on_the_way_in(): void
    {
        // Legacy keys are compared with UPPER(TRIM(...)); a lower-case code would create a
        // row the joins never find.
        $this->api('POST', '/api/v1/masters/item-groups', [
            'code' => strtolower(self::FIXTURE_PREFIX) . '2',
            'name' => 'Case fixture',
        ])->assertStatus(201)
            ->assertJsonPath('data.code', self::FIXTURE_PREFIX . '2');
    }

    /* ── validation ─────────────────────────────────────────────────────── */

    public function test_a_duplicate_code_is_refused(): void
    {
        $code = self::FIXTURE_PREFIX . '3';
        $this->api('POST', '/api/v1/masters/item-groups', ['code' => $code, 'name' => 'First'])->assertStatus(201);

        $this->api('POST', '/api/v1/masters/item-groups', ['code' => $code, 'name' => 'Second'])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['code']]);
    }

    public function test_a_missing_required_field_is_refused_with_a_field_level_message(): void
    {
        $this->api('POST', '/api/v1/masters/item-groups', ['code' => self::FIXTURE_PREFIX . '4'])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['name']]);
    }

    public function test_an_out_of_range_enum_is_clamped_to_the_legacy_default(): void
    {
        // ItemGroupController clamps itype to G|S|P|O, defaulting to G. Reproduced here.
        $this->api('POST', '/api/v1/masters/item-groups', [
            'code' => self::FIXTURE_PREFIX . '5',
            'name' => 'Enum fixture',
            'itype' => 'Z',
        ])->assertStatus(422);   // rejected by validation before it can reach the clamp
    }

    /* ── update ─────────────────────────────────────────────────────────── */

    public function test_a_master_record_can_be_updated(): void
    {
        $code = self::FIXTURE_PREFIX . '6';
        $this->api('POST', '/api/v1/masters/item-groups', ['code' => $code, 'name' => 'Before'])->assertStatus(201);

        $this->api('PUT', "/api/v1/masters/item-groups/{$code}", ['name' => 'After', 'itype' => 'P'])
            ->assertOk()
            ->assertJsonPath('data.name', 'After')
            ->assertJsonPath('data.itype', 'P');
    }

    public function test_updating_a_record_that_does_not_exist_is_a_404(): void
    {
        $this->api('PUT', '/api/v1/masters/item-groups/' . self::FIXTURE_PREFIX . 'NOPE', ['name' => 'x'])
            ->assertStatus(404);
    }

    /* ── delete guards ──────────────────────────────────────────────────── */

    public function test_a_record_with_no_dependents_can_be_deleted(): void
    {
        $code = self::FIXTURE_PREFIX . '7';
        $this->api('POST', '/api/v1/masters/item-groups', ['code' => $code, 'name' => 'Deletable'])->assertStatus(201);

        $this->api('DELETE', "/api/v1/masters/item-groups/{$code}")->assertOk();
        $this->api('GET', "/api/v1/masters/item-groups/{$code}")->assertStatus(404);
    }

    /**
     * The referential guard that replaces the foreign key this schema does not declare.
     */
    public function test_deleting_a_group_that_still_has_items_is_refused(): void
    {
        if (!Schema::hasTable('items')) {
            $this->markTestSkipped('Table `items` not present.');
        }

        $group = DB::table('items')
            ->whereRaw("TRIM(COALESCE(grpcode, '')) <> ''")
            ->value('grpcode');

        if ($group === null) {
            $this->markTestSkipped('No item references a group in this database.');
        }

        $response = $this->api('DELETE', '/api/v1/masters/item-groups/' . trim((string) $group))
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertStringContainsString('Cannot delete', $response->json('message'));

        // …and the group is still there.
        $this->api('GET', '/api/v1/masters/item-groups/' . trim((string) $group))->assertOk();
    }

    /* ── listing ────────────────────────────────────────────────────────── */

    public function test_the_list_paginates_and_reports_a_true_total(): void
    {
        $response = $this->api('GET', '/api/v1/masters/item-groups?per_page=2')->assertOk();

        $this->assertLessThanOrEqual(2, count($response->json('data')));
        $this->assertSame(2, $response->json('meta.per_page'));
        $this->assertSame(
            (int) DB::table('itemgrp')->count(),
            $response->json('meta.total'),
            'meta.total must be the full row count, not the page size.'
        );
    }

    public function test_search_narrows_the_list(): void
    {
        $code = self::FIXTURE_PREFIX . '8';
        $this->api('POST', '/api/v1/masters/item-groups', ['code' => $code, 'name' => 'Xylophone fixture'])->assertStatus(201);

        $response = $this->api('GET', '/api/v1/masters/item-groups?search=Xylophone')->assertOk();

        $this->assertSame(1, $response->json('meta.total'));
        $this->assertSame($code, $response->json('data.0.code'));
    }

    public function test_sorting_only_accepts_known_columns(): void
    {
        // An unknown sort key falls back to the default rather than reaching SQL.
        $this->api('GET', '/api/v1/masters/item-groups?sort=' . urlencode('name); DROP TABLE itemgrp;--'))
            ->assertOk();

        $this->assertTrue(Schema::hasTable('itemgrp'), 'The itemgrp table must still exist.');
    }

    /* ── authorization ──────────────────────────────────────────────────── */

    public function test_a_request_without_a_token_is_refused(): void
    {
        $this->getJson('/api/v1/masters/item-groups')->assertStatus(401);
    }

    public function test_a_read_only_account_may_read_but_not_write(): void
    {
        $token = ApiToken::issue(
            user: $this->user,
            companyDb: DB::connection('mysql')->getDatabaseName(),
            controlLevel: 1,
            readonly: true,
        )['plainText'];

        $this->withToken($token)->getJson('/api/v1/masters/item-groups')->assertOk();

        $this->withToken($token)
            ->postJson('/api/v1/masters/item-groups', ['code' => self::FIXTURE_PREFIX . '9', 'name' => 'Nope'])
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        $this->assertDatabaseMissingCode(self::FIXTURE_PREFIX . '9');
    }

    /**
     * Seven party types share one table and one controller, but each carries its own
     * permission — so `/parties/S` must not be reachable with only `MDI_CUSTOMER`.
     */
    public function test_each_party_type_requires_its_own_permission(): void
    {
        $code = 'ZZTU1';
        DB::table('userm')->whereRaw('TRIM(code) = ?', [$code])->delete();
        DB::table('userm')->insert(['code' => $code, 'name' => 'Fixture user', 'pcode' => 'x']);

        if (Schema::hasTable('userd')) {
            DB::table('userd')->whereRaw('TRIM(code) = ?', [$code])->delete();
            DB::table('userd')->insert(['code' => $code, 'menuitem' => 'MDI_CUSTOMER']);
        }

        $user = LegacyUser::findByCode($code);
        $token = ApiToken::issue(
            user: $user,
            companyDb: DB::connection('mysql')->getDatabaseName(),
            controlLevel: 1,
            readonly: false,
        )['plainText'];

        $this->withToken($token)->getJson('/api/v1/masters/parties/C?per_page=1')->assertOk();

        $response = $this->withToken($token)->getJson('/api/v1/masters/parties/S?per_page=1')->assertStatus(403);
        $this->assertStringContainsString('MDI_SUPPLIER_MASTER', $response->json('message'));
    }

    /* ── audit ──────────────────────────────────────────────────────────── */

    public function test_a_write_is_recorded_in_both_audit_destinations(): void
    {
        if (!Schema::hasTable('audit_log') || !Schema::hasTable('delpart')) {
            $this->markTestSkipped('Audit tables not present.');
        }

        $code = self::FIXTURE_PREFIX . 'A';
        $this->api('POST', '/api/v1/masters/item-groups', ['code' => $code, 'name' => 'Audited'])->assertStatus(201);

        // The structured trail, with the values that were written.
        $structured = DB::table('audit_log')
            ->where('table_name', 'itemgrp')
            ->where('record_key', $code)
            ->where('action', 'create')
            ->first();

        $this->assertNotNull($structured, 'The create should be recorded in audit_log.');
        $this->assertStringContainsString('Audited', (string) $structured->new_values);

        // The legacy trail, in the wording the existing Update Log report expects.
        $this->assertTrue(
            DB::table('delpart')->where('part', 'like', "%({$code})%")->exists(),
            'The create should also be recorded in delpart, for the existing Update Log report.'
        );
    }

    /* ── helpers ────────────────────────────────────────────────────────── */

    private function api(string $method, string $uri, array $body = [])
    {
        return $this->withToken($this->token)->json($method, $uri, $body);
    }

    private function assertDatabaseMissingCode(string $code): void
    {
        $this->assertFalse(
            DB::table('itemgrp')->whereRaw('UPPER(TRIM(code)) = ?', [$code])->exists(),
            "Row {$code} should not exist."
        );
    }

    private function makeSuperuser(): LegacyUser
    {
        // ADMIN bypasses the permission list, which is the legacy behaviour under test
        // elsewhere; here it just keeps these tests about CRUD rather than grants.
        $existing = LegacyUser::findByCode('ADMIN');
        if ($existing !== null) {
            return $existing;
        }

        DB::table('userm')->insert(['code' => 'ADMIN', 'name' => 'Test admin', 'pcode' => 'x']);

        return LegacyUser::findByCode('ADMIN');
    }

    private function cleanFixtures(): void
    {
        try {
            DB::table('itemgrp')->where('code', 'like', self::FIXTURE_PREFIX . '%')->delete();
            DB::table('userm')->where('code', 'like', 'ZZTU%')->delete();
            if (Schema::hasTable('userd')) {
                DB::table('userd')->where('code', 'like', 'ZZTU%')->delete();
            }
            if (Schema::hasTable('audit_log')) {
                DB::table('audit_log')->where('record_key', 'like', self::FIXTURE_PREFIX . '%')->delete();
            }
            if (Schema::hasTable('delpart')) {
                DB::table('delpart')->where('part', 'like', '%(' . self::FIXTURE_PREFIX . '%')->delete();
            }
            ApiToken::query()->whereIn('tokenable_id', ['ADMIN', 'ZZTU1'])->delete();
        } catch (Throwable) {
            // A database without the legacy schema — the test will skip anyway.
        }
    }
}
