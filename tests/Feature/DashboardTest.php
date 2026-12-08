<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Caregiver;
use App\Models\Control;
use App\Models\Elder;
use App\Models\Medication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_user_without_elder_sees_empty_state(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))
            ->assertOk()->assertSee('Buat profil lansia')->assertSee('Belum ada permintaan pendamping.');
    }

    public function test_dashboard_displays_authenticated_users_elder(): void
    {
        $user = User::factory()->create();
        $user->elder()->create(['name' => 'Actual Elder', 'age' => 74, 'health_condition' => 'Artritis']);

        $this->actingAs($user)->get(route('dashboard'))->assertOk()
            ->assertSee('Actual Elder')->assertSee('Artritis')->assertDontSee('Ibu Sari');
    }

    public function test_dashboard_shows_medications_and_today_completion_percentage(): void
    {
        $elder = User::factory()->create()->elder()->create(['name' => 'Elder', 'age' => 70]);
        Medication::create(['elder_id' => $elder->id, 'name' => 'Medicine A', 'dosage' => '10 mg', 'period' => 'Pagi', 'time' => '08:00:00', 'last_taken_date' => today()]);
        Medication::create(['elder_id' => $elder->id, 'name' => 'Medicine B', 'dosage' => '5 mg', 'period' => 'Malam', 'time' => '20:00:00', 'last_taken_date' => today()->subDay()]);
        Medication::create(['elder_id' => $elder->id, 'name' => 'Medicine C', 'dosage' => '1 mg', 'period' => 'Siang', 'time' => '12:00:00', 'last_taken_date' => null]);

        $this->actingAs($elder->user)->get(route('dashboard'))->assertOk()
            ->assertSee('Medicine A')->assertSee('Sudah diminum')->assertSee('1 dari 3 diminum')
            ->assertSee('width: 33%')->assertSee('Medicine B')->assertSee('Medicine C');
    }

    public function test_zero_medication_schedules_have_zero_completion(): void
    {
        $user = User::factory()->create();
        $user->elder()->create(['name' => 'Elder', 'age' => 70]);

        $this->actingAs($user)->get(route('dashboard'))->assertOk()
            ->assertSee('0 dari 0 diminum')->assertSee('width: 0%');
    }

    public function test_dashboard_selects_nearest_upcoming_unfinished_control(): void
    {
        $elder = User::factory()->create()->elder()->create(['name' => 'Elder', 'age' => 70]);
        $elder->controls()->createMany([
            ['control_date' => today()->addDays(5), 'place' => 'Later Clinic', 'is_done' => false],
            ['control_date' => today(), 'place' => 'Today Clinic', 'is_done' => false],
            ['control_date' => today()->addDay(), 'place' => 'Completed Clinic', 'is_done' => true],
            ['control_date' => today()->subDay(), 'place' => 'Past Clinic', 'is_done' => false],
        ]);

        $this->actingAs($elder->user)->get(route('dashboard'))->assertOk()
            ->assertSee('Today Clinic')->assertDontSee('Completed Clinic')->assertDontSee('Past Clinic');
    }

    public function test_booking_counts_are_scoped_and_use_status_mapping(): void
    {
        $user = User::factory()->create();
        $elder = $user->elder()->create(['name' => 'Elder', 'age' => 70]);
        $otherUser = User::factory()->create();
        $otherElder = $otherUser->elder()->create(['name' => 'Other Elder', 'age' => 68]);
        $caregiver = Caregiver::create(['name' => 'Caregiver', 'service_type' => 'Care', 'review_count' => 0]);

        foreach (['submitted', 'submitted', 'completed', 'cancelled'] as $status) {
            $user->bookings()->create([
                'elder_id' => $elder->id,
                'caregiver_id' => $caregiver->id,
                'booking_date' => today(),
                'start_time' => '09:00',
                'end_time' => '10:00',
                'status' => $status,
            ]);
        }
        $otherUser->bookings()->createMany(array_map(fn ($status) => [
            'elder_id' => $otherElder->id,
            'caregiver_id' => $caregiver->id,
            'booking_date' => today(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => $status,
        ], ['submitted', 'completed', 'cancelled']));

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Diajukan')
            ->assertSee('2')
            ->assertSee('Selesai')
            ->assertSee('1')
            ->assertSee('Dibatalkan');

        $this->assertSame(1, substr_count($response->getContent(), '<dd class="font-bold">2</dd>'));
        $this->assertSame(2, substr_count($response->getContent(), '<dd class="font-bold">1</dd>'));
    }

    public function test_user_cannot_see_another_users_elder_related_data(): void
    {
        $owner = User::factory()->create();
        $elder = $owner->elder()->create(['name' => 'Secret Elder', 'age' => 80]);
        Medication::create(['elder_id' => $elder->id, 'name' => 'Secret Medicine', 'dosage' => '1 mg', 'period' => 'Pagi', 'time' => '08:00:00']);
        $elder->controls()->create(['control_date' => today(), 'place' => 'Secret Clinic', 'is_done' => false]);
        $visitor = User::factory()->create();

        $this->actingAs($visitor)->get(route('dashboard'))->assertOk()
            ->assertDontSee('Secret Elder')->assertDontSee('Secret Medicine')->assertDontSee('Secret Clinic');
    }
}
