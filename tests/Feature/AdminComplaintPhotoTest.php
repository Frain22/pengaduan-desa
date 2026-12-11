<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminComplaintPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_complaint_list_displays_the_uploaded_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('complaints/photo.jpg', 'test image');

        $admin = User::factory()->create(['role' => 'admin']);
        $reporter = User::factory()->create();
        $category = Category::create(['name' => 'Jalan Rusak']);
        $complaint = Complaint::create([
            'user_id' => $reporter->id,
            'category_id' => $category->id,
            'title' => 'Jalan berlubang',
            'description' => 'Ada lubang besar di jalan.',
            'location' => 'Desa',
            'photo' => 'complaints/photo.jpg',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.complaints.index'));

        $response->assertOk()
            ->assertSee('admin-complaint-thumbnail', false)
            ->assertSee($complaint->photo_url, false)
            ->assertSee('Foto pengaduan '.$complaint->ticket, false);
    }
}
