<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_monthly_history_and_its_summary(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['role' => 'admin']);
        $reporter = User::factory()->create();
        $category = Category::create(['name' => 'Jalan Rusak']);

        $this->createComplaint($reporter, $category, 'Pending May complaint', 'pending', '2026-05-04 10:00:00');
        $this->createComplaint($reporter, $category, 'Completed May complaint', 'selesai', '2026-05-20 10:00:00');
        $this->createComplaint($reporter, $category, 'June complaint', 'diproses', '2026-06-02 10:00:00');

        $response = $this->actingAs($admin)->get(route('admin.history', [
            'month' => 5,
            'year' => 2026,
        ]));

        $response->assertOk()
            ->assertSee('Mei 2026')
            ->assertSee('Pending May complaint')
            ->assertSee('Completed May complaint')
            ->assertDontSee('June complaint')
            ->assertSee('Pengaduan per Bulan (2026)');
    }

    public function test_history_status_filter_only_filters_the_list(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create(['role' => 'admin']);
        $reporter = User::factory()->create();
        $category = Category::create(['name' => 'Jalan Rusak']);

        $this->createComplaint($reporter, $category, 'Pending May complaint', 'pending', '2026-05-04 10:00:00');
        $this->createComplaint($reporter, $category, 'Completed May complaint', 'selesai', '2026-05-20 10:00:00');

        $response = $this->actingAs($admin)->get(route('admin.history', [
            'month' => 5,
            'year' => 2026,
            'status' => 'selesai',
        ]));

        $response->assertOk()
            ->assertSee('Completed May complaint')
            ->assertDontSee('Pending May complaint');
    }

    private function createComplaint(User $reporter, Category $category, string $title, string $status, string $createdAt): void
    {
        Complaint::create([
            'user_id' => $reporter->id,
            'category_id' => $category->id,
            'ticket' => 'ADU-'.strtoupper(str_replace(' ', '-', $title)),
            'title' => $title,
            'description' => 'Deskripsi pengaduan.',
            'location' => 'Desa',
            'status' => $status,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
