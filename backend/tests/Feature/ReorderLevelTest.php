<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Rotable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Reorder-level table.
 *
 * Uses RefreshDatabase, so it runs on the throwaway SQLite connection configured below
 * rather than the company database — `migrate:fresh` would otherwise drop the live
 * schema. `Item` and `Rotable` are the two tables here that do have Laravel migrations,
 * so SQLite can represent them.
 */
class ReorderLevelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Point the default connection at throwaway SQLite before any trait runs.
     *
     * Laravel builds the application in refreshApplication() and then runs the test's
     * traits, so this is the last moment before RefreshDatabase would issue
     * `migrate:fresh` — which against the company database would drop every table.
     */
    protected function refreshApplication(): void
    {
        parent::refreshApplication();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        \Illuminate\Support\Facades\DB::purge('sqlite');
    }

    protected function setUp(): void
    {
        parent::setUp();

        Item::create([
            'code' => 'TEST001',
            'name' => 'Test Item',
        ]);
    }

    public function test_can_view_reorder_page(): void
    {
        $response = $this->get('/reorder');

        $response->assertStatus(200);

        // Not assertViewIs(): InjectResponsiveCss rewrites the rendered HTML and returns a
        // plain Response, so the view binding is no longer attached by the time the test
        // sees it. Asserting on the rendered output checks the same thing and does not
        // depend on that middleware's internals.
        $response->assertSee('ReOrder Level Table', false);
    }

    public function test_can_get_item_details(): void
    {
        $response = $this->postJson('/reorder/get-item', [
            'code' => 'TEST001',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'item' => [
                    'code' => 'TEST001',
                    'name' => 'Test Item',
                ],
            ]);
    }

    public function test_cannot_get_nonexistent_item(): void
    {
        $response = $this->postJson('/reorder/get-item', [
            'code' => 'INVALID',
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_can_save_reorder_levels(): void
    {
        $response = $this->postJson('/reorder/save', [
            'code' => 'TEST001',
            'levels' => [
                [
                    'model' => 'MODEL-A',
                    'size' => 'SMALL',
                    'weight1' => 10.5,
                    'weight2' => 50.0,
                    'minqty' => 100,
                    'maxqty' => 500,
                ],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('rotable', [
            'code' => 'TEST001',
            'model' => 'MODEL-A',
            'size' => 'SMALL',
        ]);
    }

    public function test_can_delete_all_reorder_levels(): void
    {
        Rotable::create([
            'code' => 'TEST001',
            'model' => 'MODEL-A',
            'size' => 'SMALL',
            'weight1' => 10.5,
            'weight2' => 50.0,
            'minqty' => 100,
            'maxqty' => 500,
        ]);

        $response = $this->postJson('/reorder/delete-all', [
            'code' => 'TEST001',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('rotable', [
            'code' => 'TEST001',
        ]);
    }

    public function test_validation_fails_for_invalid_data(): void
    {
        $response = $this->postJson('/reorder/save', [
            'code' => 'TEST001',
            'levels' => [
                [
                    'model' => str_repeat('A', 30),
                    'weight1' => -10,
                ],
            ],
        ]);

        $response->assertStatus(422);
    }

    public function test_can_search_items(): void
    {
        Item::create([
            'code' => 'SEARCH01',
            'name' => 'Searchable Item',
        ]);

        $response = $this->getJson('/reorder/search-items?search=SEARCH');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'code' => 'SEARCH01',
            ]);
    }

    public function test_reorder_levels_are_deleted_when_item_is_deleted(): void
    {
        $item = Item::create([
            'code' => 'DELETE01',
            'name' => 'Item to Delete',
        ]);

        Rotable::create([
            'code' => 'DELETE01',
            'model' => 'MODEL-X',
            'size' => 'LARGE',
            'weight1' => 20,
            'weight2' => 100,
            'minqty' => 50,
            'maxqty' => 200,
        ]);

        $item->delete();

        $this->assertDatabaseMissing('rotable', [
            'code' => 'DELETE01',
        ]);
    }
}

