<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile'));

        $response->assertOk();
    }

    public function test_student_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('profile.update'), [
                'name' => 'Amos Mahasiswa',
                'nim' => '11S22099',
                'phone' => '081234567890',
                'dormitory' => 'Asrama Nikola Tesla',
                'room_number' => '204A',
                'program_studi' => 'S1 Informatika',
                'angkatan' => 2022,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertSame('Amos Mahasiswa', $user->name);
        $this->assertSame('11S22099', $user->nim);
        $this->assertSame('Asrama Nikola Tesla', $user->dormitory);
        $this->assertSame('204A', $user->room_number);
    }

    public function test_duplicate_nim_is_rejected(): void
    {
        User::factory()->create(['nim' => '11S22001']);
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('profile.update'), [
                'name' => $user->name,
                'nim' => '11S22001',
            ]);

        $response->assertSessionHasErrors(['nim']);
    }
}
