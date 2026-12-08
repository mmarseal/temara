<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ControlTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $overrides = []): array
    {
        return array_merge(['control_date' => today()->addDay()->toDateString(), 'place' => 'Klinik Utama'], $overrides);
    }

    public function test_guest_is_redirected_and_user_without_elder_sees_profile_prompt(): void
    {
        $this->get(route('controls.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('controls.index'))->assertOk()
            ->assertSee('Buat profil lansia')->assertDontSee('name="control_date"', false);
    }

    public function test_user_can_create_update_delete_and_complete_own_control(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Elder', 'age' => 70]);

        $this->actingAs($user)->post(route('controls.store'), $this->data(['is_done' => true]))->assertRedirect(route('controls.index'));
        $control = $elder->controls()->firstOrFail();
        $this->assertFalse($control->is_done);
        $this->get(route('controls.edit', $control))->assertOk()->assertSee('Klinik Utama');
        $this->put(route('controls.update', $control), $this->data(['place' => 'Klinik Baru', 'is_done' => true]))->assertRedirect(route('controls.index'));
        $control->refresh();
        $this->assertSame('Klinik Baru', $control->place);
        $this->assertFalse($control->is_done);
        $this->post(route('controls.complete', $control))->assertRedirect(route('controls.index'));
        $this->post(route('controls.complete', $control))->assertRedirect(route('controls.index'));
        $this->assertTrue($control->fresh()->is_done);
        $this->delete(route('controls.destroy', $control))->assertRedirect(route('controls.index'));
        $this->assertDatabaseMissing('controls', ['id' => $control->id]);
    }

    public function test_ownership_is_scoped_and_user_ids_are_ignored(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Elder A', 'age' => 70]);
        $other = User::factory()->create();
        $otherElder = $other->elder()->create(['name' => 'Elder B', 'age' => 70]);
        $control = $otherElder->controls()->create($this->data());

        $this->actingAs($user)->post(route('controls.store'), $this->data(['elder_id' => $otherElder->id, 'user_id' => $other->id]))
            ->assertRedirect(route('controls.index'));
        $this->assertDatabaseHas('controls', ['elder_id' => $elder->id, 'place' => 'Klinik Utama']);
        $this->get(route('controls.edit', $control))->assertNotFound();
        $this->put(route('controls.update', $control), $this->data())->assertNotFound();
        $this->delete(route('controls.destroy', $control))->assertNotFound();
        $this->post(route('controls.complete', $control))->assertNotFound();
        $this->assertFalse($control->fresh()->is_done);
    }

    public function test_control_input_is_validated(): void
    {
        $user = User::factory()->create();
        $user->elder()->create(['name' => 'Elder', 'age' => 70]);

        $this->actingAs($user)->from(route('controls.index'))->post(route('controls.store'), [
            'control_date' => 'invalid-date', 'place' => str_repeat('x', 181),
        ])->assertRedirect(route('controls.index'))->assertSessionHasErrors(['control_date', 'place']);
    }

    public function test_index_separates_upcoming_and_history(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Elder', 'age' => 70]);
        $elder->controls()->createMany([
            $this->data(['place' => 'Upcoming']),
            $this->data(['place' => 'Done', 'is_done' => true]),
            $this->data(['control_date' => today()->subDay(), 'place' => 'Past']),
        ]);

        $this->actingAs($user)->get(route('controls.index'))->assertOk()
            ->assertSee('Upcoming')->assertSee('Done')->assertSee('Past');
    }
}
