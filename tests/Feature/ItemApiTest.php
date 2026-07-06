<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a default user with admin role for all tests
        $this->user = User::factory()->create([
            'role' => 'admin',
        ]);

        // Create a category needed for item foreign key
        $this->category = Category::create([
            'name' => 'Elektronik',
            'description' => 'Kategori barang elektronik',
        ]);
    }

    /** @test */
    public function test_can_list_items()
    {
        // Arrange: create some items
        Item::create([
            'name' => 'Laptop',
            'price' => 15000000,
            'stock' => 10,
            'category_id' => $this->category->id,
        ]);
        Item::create([
            'name' => 'Mouse',
            'price' => 250000,
            'stock' => 50,
            'category_id' => $this->category->id,
        ]);

        // Act: authenticate and hit the index endpoint
        Sanctum::actingAs($this->user);
        $response = $this->getJson('/api/v1/items');

        // Assert: status 200 and JSON structure
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'name', 'price', 'stock', 'category_id'],
                ],
                'message',
            ])
            ->assertJsonCount(2, 'data');
    }

    /** @test */
    public function test_can_create_item()
    {
        // Arrange: prepare item data
        $itemData = [
            'name' => 'Keyboard',
            'price' => 500000,
            'stock' => 20,
            'category_id' => $this->category->id,
        ];

        // Act: authenticate and hit the store endpoint
        Sanctum::actingAs($this->user);
        $response = $this->postJson('/api/v1/items', $itemData);

        // Assert: status 201 and data stored in DB
        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => ['id', 'name', 'price', 'stock', 'category_id'],
                'message',
            ])
            ->assertJson([
                'success' => true,
                'data' => ['name' => 'Keyboard'],
            ]);

        $this->assertDatabaseHas('items', [
            'name' => 'Keyboard',
            'price' => 500000,
            'stock' => 20,
            'category_id' => $this->category->id,
        ]);
    }

    /** @test */
    public function test_can_update_item()
    {
        // Arrange: create an item first
        $item = Item::create([
            'name' => 'Monitor',
            'price' => 3000000,
            'stock' => 5,
            'category_id' => $this->category->id,
        ]);

        $updatedData = [
            'name' => 'Monitor 4K',
            'price' => 5000000,
            'stock' => 3,
        ];

        // Act: authenticate and hit the update endpoint
        Sanctum::actingAs($this->user);
        $response = $this->putJson("/api/v1/items/{$item->id}", $updatedData);

        // Assert: status 200 and data updated in DB
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'message',
            ])
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Monitor 4K',
                    'price' => 5000000,
                    'stock' => 3,
                ],
            ]);

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'name' => 'Monitor 4K',
            'price' => 5000000,
            'stock' => 3,
        ]);
    }

    /** @test */
    public function test_can_delete_item()
    {
        // Arrange: create an item first
        $item = Item::create([
            'name' => 'Speaker',
            'price' => 750000,
            'stock' => 15,
            'category_id' => $this->category->id,
        ]);

        // Act: authenticate and hit the destroy endpoint
        Sanctum::actingAs($this->user);
        $response = $this->deleteJson("/api/v1/items/{$item->id}");

        // Assert: status 204 and data removed from DB
        $response->assertStatus(204);

        $this->assertDatabaseMissing('items', [
            'id' => $item->id,
        ]);
    }
}
