<?php

namespace Tests\Feature;

use App\Models\Medication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge(['name' => 'Obat A', 'dosage' => '10 mg', 'period' => 'Pagi', 'time' => '08:30'], $overrides);
    }

    public function test_guest_cannot_access_medication_routes(): void
    {
        $this->get(route('medications.index'))->assertRedirect(route('login'));
        $this->post(route('medications.store'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_user_without_elder_sees_prompt_and_cannot_create_medication(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('medications.index'))->assertOk()->assertSee('buat profil lansia');
        $this->post(route('medications.store'), $this->payload())->assertRedirect(route('elder'));
        $this->assertDatabaseCount('medications', 0);
    }

    public function test_user_sees_only_own_medications_and_empty_state(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Elder A', 'age' => 70]);
        $elder->medications()->create($this->payload());
        $other = User::factory()->create();
        $otherElder = $other->elder()->create(['name' => 'Elder B', 'age' => 70]);
        $otherElder->medications()->create($this->payload(['name' => 'Secret Drug']));

        $this->actingAs($user)->get(route('medications.index'))->assertOk()->assertSee('Obat A')->assertDontSee('Secret Drug');
        $this->actingAs(User::factory()->create())->get(route('medications.index'))
            ->assertOk()
            ->assertSee('Buat profil lansia terlebih dahulu')
            ->assertSee('buat profil lansia')
            ->assertDontSee('name="name"', false)
            ->assertDontSee('Obat A');
    }

    public function test_user_can_create_medication_and_ownership_fields_are_ignored(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Elder A', 'age' => 70]);
        $other = User::factory()->create();
        $otherElder = $other->elder()->create(['name' => 'Elder B', 'age' => 70]);

        $this->actingAs($user)->post(route('medications.store'), $this->payload(['elder_id' => $otherElder->id, 'user_id' => $other->id]))
            ->assertRedirect(route('medications.index'));

        $this->assertDatabaseHas('medications', ['elder_id' => $elder->id, 'name' => 'Obat A']);
        $this->assertDatabaseMissing('medications', ['elder_id' => $otherElder->id, 'name' => 'Obat A']);
    }

    public function test_user_can_edit_and_delete_own_medication(): void
    {
        $elder = User::factory()->create()->elder()->create(['name' => 'Elder', 'age' => 70]);
        $medication = $elder->medications()->create($this->payload());

        $this->actingAs($elder->user)->get(route('medications.edit', $medication))->assertOk()->assertSee('Obat A');
        $this->put(route('medications.update', $medication), $this->payload(['name' => 'Updated']))->assertRedirect(route('medications.index'));
        $this->assertDatabaseHas('medications', ['id' => $medication->id, 'name' => 'Updated']);
        $this->delete(route('medications.destroy', $medication))->assertRedirect(route('medications.index'));
        $this->assertDatabaseMissing('medications', ['id' => $medication->id]);
    }

    public function test_validation_rejects_invalid_fields_and_period(): void
    {
        $user = User::factory()->create();
        $user->elder()->create(['name' => 'Elder', 'age' => 70]);

        $this->actingAs($user)->from(route('medications.index'))->post(route('medications.store'), $this->payload([
            'name' => str_repeat('x', 151), 'dosage' => str_repeat('x', 101), 'period' => 'Dini hari', 'time' => '25:61',
        ]))->assertRedirect(route('medications.index'))->assertSessionHasErrors(['name', 'dosage', 'period', 'time']);
    }

    public function test_another_user_cannot_edit_delete_or_take_medication(): void
    {
        $owner = User::factory()->create();
        $elder = $owner->elder()->create(['name' => 'Owner elder', 'age' => 70]);
        $medication = $elder->medications()->create($this->payload());
        $intruder = User::factory()->create();
        $intruder->elder()->create(['name' => 'Intruder elder', 'age' => 70]);

        $this->actingAs($intruder)->get(route('medications.edit', $medication))->assertNotFound();
        $this->put(route('medications.update', $medication), $this->payload(['name' => 'Tampered']))->assertNotFound();
        $this->delete(route('medications.destroy', $medication))->assertNotFound();
        $this->post(route('medications.take', $medication))->assertNotFound();
        $this->assertDatabaseHas('medications', ['id' => $medication->id, 'name' => 'Obat A', 'last_taken_date' => null]);
    }

    public function test_take_sets_today_idempotently_and_dashboard_reflects_status(): void
    {
        $elder = User::factory()->create()->elder()->create(['name' => 'Elder', 'age' => 70]);
        $medication = $elder->medications()->create($this->payload(['last_taken_date' => today()->subDay()]));
        $user = $elder->user;

        $this->actingAs($user)->post(route('medications.take', $medication))->assertRedirect(route('medications.index'));
        $this->post(route('medications.take', $medication))->assertRedirect(route('medications.index'));
        $medication->refresh();
        $this->assertSame(today()->toDateString(), $medication->last_taken_date->toDateString());
        $this->assertSame('Obat A', $medication->name);
        $this->assertSame('10 mg', $medication->dosage);
        $this->get(route('dashboard'))->assertOk()->assertSee('Sudah diminum')->assertSee('1 dari 1 diminum');
    }

    public function test_older_or_null_taken_date_is_not_taken_today(): void
    {
        $elder = User::factory()->create()->elder()->create(['name' => 'Elder', 'age' => 70]);
        $elder->medications()->create($this->payload(['last_taken_date' => today()->subDay()]));
        $elder->medications()->create($this->payload(['name' => 'Never taken', 'last_taken_date' => null]));

        $this->actingAs($elder->user)->get(route('medications.index'))->assertOk()
            ->assertSee('Belum diminum')->assertDontSee('Sudah diminum');
    }
}
