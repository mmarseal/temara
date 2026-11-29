<?php

namespace Tests\Feature;

use App\Models\Elder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElderProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_elder_profile(): void
    {
        $this->get(route('elder'))->assertRedirect(route('login'));
    }

    public function test_user_sees_empty_form_without_an_elder_profile(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('elder'))
            ->assertOk()
            ->assertSee('Buat profil lansia')
            ->assertSee('name="health_condition"', false)
            ->assertDontSee('Ibu Sari');
    }

    public function test_user_can_create_elder_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('elder.store'), [
            'name' => 'Sari Rahma',
            'age' => 72,
            'health_condition' => 'Hipertensi',
        ])->assertRedirect(route('elder'));

        $this->assertDatabaseHas('elders', [
            'user_id' => $user->id,
            'name' => 'Sari Rahma',
            'age' => 72,
            'health_condition' => 'Hipertensi',
        ]);
    }

    public function test_user_can_update_own_elder_profile(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Sari', 'age' => 70]);

        $this->actingAs($user)->put(route('elder.update'), [
            'name' => 'Sari Updated',
            'age' => 71,
            'health_condition' => null,
        ])->assertRedirect(route('elder'));

        $this->assertDatabaseHas('elders', ['id' => $elder->id, 'name' => 'Sari Updated', 'age' => 71]);
    }

    public function test_user_cannot_create_a_second_elder_profile(): void
    {
        $user = User::factory()->create();
        $user->elder()->create(['name' => 'First', 'age' => 70]);

        $this->actingAs($user)->post(route('elder.store'), ['name' => 'Second', 'age' => 71])
            ->assertSessionHasErrors('profile');

        $this->assertDatabaseCount('elders', 1);
    }

    public function test_submitted_user_id_cannot_assign_profile_to_another_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)->post(route('elder.store'), [
            'user_id' => $otherUser->id,
            'name' => 'Owned by current user',
            'age' => 60,
        ])->assertRedirect(route('elder'));

        $this->assertDatabaseHas('elders', ['user_id' => $user->id, 'name' => 'Owned by current user']);
        $this->assertDatabaseMissing('elders', ['user_id' => $otherUser->id]);
    }

    public function test_user_cannot_view_or_update_another_users_profile(): void
    {
        $owner = User::factory()->create();
        $owner->elder()->create(['name' => 'Private profile', 'age' => 75]);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('elder'))->assertOk()->assertDontSee('Private profile');

        $this->put(route('elder.update'), ['name' => 'Tampered', 'age' => 40])
            ->assertNotFound();

        $this->assertDatabaseHas('elders', ['user_id' => $owner->id, 'name' => 'Private profile']);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('elder'))
            ->post(route('elder.store'), ['name' => str_repeat('x', 101), 'age' => 256])
            ->assertRedirect(route('elder'))
            ->assertSessionHasErrors(['name', 'age']);
    }

    public function test_nullable_health_condition_is_accepted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('elder.store'), [
            'name' => 'Without Condition',
            'age' => 60,
            'health_condition' => null,
        ])->assertRedirect(route('elder'));

        $this->assertDatabaseHas('elders', ['user_id' => $user->id, 'health_condition' => null]);
    }
}
