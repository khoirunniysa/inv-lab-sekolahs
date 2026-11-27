<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpdateProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_their_profile_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-photos/previous.jpg', 'previous photo');
        $user = User::factory()->create(['profile_photo_path' => 'profile-photos/previous.jpg']);
        $photo = UploadedFile::fake()->image('profile.jpg');

        $response = $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('profile.photo.update'), ['profile_photo' => $photo]);

        $response->assertRedirectBackWithoutErrors();
        $user->refresh();
        $this->assertNotNull($user->profile_photo_path);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'profile_photo_path' => $user->profile_photo_path,
        ]);
        $this->assertTrue(Storage::disk('public')->exists($user->profile_photo_path));
        $this->assertFalse(Storage::disk('public')->exists('profile-photos/previous.jpg'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-open-modal="profilePhotoModal"', false)
            ->assertSee('Ganti Foto Profil');
    }

    public function test_non_image_profile_photo_is_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('dashboard'))
            ->followingRedirects()
            ->post(route('profile.photo.update'), [
                'profile_photo' => UploadedFile::fake()->create('document.txt', 10, 'text/plain'),
            ]);

        $response->assertOk()
            ->assertSee('id="profilePhotoModal"', false)
            ->assertDontSee('class="ip-modal hidden fixed', false)
            ->assertSee('Foto profil harus berupa gambar.');
        $this->assertNull($user->fresh()->profile_photo_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_profile_photo_is_required(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('dashboard'))
            ->followingRedirects()
            ->post(route('profile.photo.update'));

        $response->assertOk()
            ->assertSee('Pilih foto profil terlebih dahulu.')
            ->assertDontSee('class="ip-modal hidden fixed', false);
        $this->assertNull($user->fresh()->profile_photo_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_profile_photo_larger_than_two_megabytes_is_rejected(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('dashboard'))
            ->followingRedirects()
            ->post(route('profile.photo.update'), [
                'profile_photo' => UploadedFile::fake()->image('large.jpg')->size(2049),
            ]);

        $response->assertOk()
            ->assertSee('Ukuran foto profil maksimal 2 MB.')
            ->assertDontSee('class="ip-modal hidden fixed', false);
        $this->assertNull($user->fresh()->profile_photo_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_guest_is_redirected_to_login_when_updating_a_profile_photo(): void
    {
        $response = $this->post(route('profile.photo.update'));

        $response->assertRedirect(route('login'));
    }
}
