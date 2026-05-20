<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_user_can_see_empty_todo_list()
    {
        $response = $this->get('/todos');
        $response->assertStatus(200);
        $response->assertSee('Belum ada tugas hari ini.');
    }

    /** @test */
    public function test_user_can_see_tugas_list_from_database()
    {
        \App\Models\Todo::create([
            'title' => 'Inisiasi Proyek',
            'is_completed' => false,
            'completed_at' => null
        ]);

        $response = $this->get('/todos');
        $response->assertStatus(200);
        $response->assertSee('Inisiasi Proyek');
        $response->assertDontSee('Belum ada tugas hari ini.');
    }

    /** @test */
    public function test_user_can_store_a_new_todo_task()
    {
        $response = $this->post('/todos', [
            'title' => 'Pembuatan Test Case'
        ]);

        $response->assertRedirect('/todos');
        $this->assertDatabaseHas('todos', [
            'title' => 'Pembuatan Test Case',
            'is_completed' => false
        ]);
    }

    /** @test */
    public function test_user_can_complete_a_todo_task()
    {
        $todo = \App\Models\Todo::create([
            'title' => 'Pembuatan Model',
            'is_completed' => false,
            'completed_at' => null
        ]);

        $response = $this->patch('/todos/' . $todo->id . '/complete');
        $response->assertRedirect('/todos');
        
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'is_completed' => true,
        ]);
        
        $this->assertNotNull($todo->refresh()->completed_at);
    }

    /** @test */
    public function test_user_can_filter_completed_todos_by_date_range()
    {
        $todoMasukFilter = \App\Models\Todo::create([
            'title' => 'Tugas Masuk Filter',
            'is_completed' => true,
            'completed_at' => now()
        ]);

        $todoLuarFilter = \App\Models\Todo::create([
            'title' => 'Tugas Luar Filter',
            'is_completed' => true,
            'completed_at' => now()->subDays(5)
        ]);

        $response = $this->get('/todos?start_date=' . now()->subDay()->format('Y-m-d') . '&end_date=' . now()->addDay()->format('Y-m-d'));
        $response->assertStatus(200);
        $response->assertSee('Tugas Masuk Filter');
        $response->assertDontSee('Tugas Luar Filter');
    }

    /** @test */
    public function test_user_can_delete_a_todo_task()
    {
        // 1. Arrange: Buat satu data tugas
        $todo = \App\Models\Todo::create([
            'title' => 'Tugas Yang Akan Dihapus',
            'is_completed' => false,
            'completed_at' => null
        ]);

        // 2. Action: Jalankan request hapus data
        $response = $this->delete('/todos/' . $todo->id);

        // 3. Assert: Pastikan diarahkan kembali ke index
        $response->assertRedirect('/todos');

        // 4. Assert: Pastikan datanya benar-benar hilang dari database
        $this->assertDatabaseMissing('todos', [
            'id' => $todo->id
        ]);
    }
}
