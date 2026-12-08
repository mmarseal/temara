<?php

namespace Tests\Feature;

use App\Models\Caregiver;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-11-28 08:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function caregiver(): Caregiver
    {
        return Caregiver::create(['name' => 'Caregiver Test', 'service_type' => 'Pendamping', 'review_count' => 0]);
    }

    private function elder(User $user, array $extra = [])
    {
        return $user->elder()->create(array_merge(['name' => 'Elder Test', 'age' => 70], $extra));
    }

    private function payload(Caregiver $caregiver, array $extra = []): array
    {
        return array_merge([
            'caregiver_id' => $caregiver->id,
            'booking_date' => '2026-11-29',
            'start_time' => '10:00',
            'end_time' => '12:00',
        ], $extra);
    }

    private function makeBooking(User $user, Caregiver $caregiver, array $attributes = [])
    {
        $elder = $user->elder()->first() ?? $this->elder($user);
        return $elder->bookings()->create(array_merge([
            'user_id' => $user->id, 'caregiver_id' => $caregiver->id,
            'booking_date' => '2026-11-27', 'start_time' => '09:00', 'end_time' => '10:00', 'status' => 'submitted',
        ], $attributes));
    }

    public function test_owner_can_cancel_submitted_booking_but_invalid_statuses_and_other_users_cannot(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $caregiver = $this->caregiver();
        $submitted = $this->makeBooking($owner, $caregiver, ['booking_date' => '2026-11-29']);
        $this->actingAs($owner)->from(route('bookings.history'))->post(route('bookings.cancel', $submitted), ['status' => 'completed'])->assertRedirect(route('bookings.history'));
        $this->assertSame('cancelled', $submitted->fresh()->status);

        foreach (['completed', 'cancelled'] as $status) {
            $record = $this->makeBooking($owner, $caregiver, ['status' => $status]);
            $this->post(route('bookings.cancel', $record))->assertSessionHas('error');
            $this->assertSame($status, $record->fresh()->status);
        }

        $foreign = $this->makeBooking($other, $caregiver, ['booking_date' => '2026-11-29']);
        $this->post(route('bookings.cancel', $foreign))->assertNotFound();
        $this->assertSame('submitted', $foreign->fresh()->status);
    }

    public function test_booking_completion_requires_elapsed_end_time_and_ignores_request_status(): void
    {
        $user = User::factory()->create();
        $caregiver = $this->caregiver();
        $future = $this->makeBooking($user, $caregiver, ['booking_date' => '2026-11-28', 'start_time' => '08:30', 'end_time' => '09:00']);
        $this->actingAs($user)->post(route('bookings.complete', $future), ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame('submitted', $future->fresh()->status);

        Carbon::setTestNow(Carbon::parse('2026-11-28 09:00:00'));
        $this->post(route('bookings.complete', $future), ['status' => 'cancelled'])->assertSessionHas('success');
        $this->assertSame('completed', $future->fresh()->status);

        $cancelled = $this->makeBooking($user, $caregiver, ['status' => 'cancelled']);
        $this->post(route('bookings.complete', $cancelled))->assertSessionHas('error');
        $this->assertSame('cancelled', $cancelled->fresh()->status);

        $foreign = $this->makeBooking(User::factory()->create(), $caregiver);
        $this->post(route('bookings.complete', $foreign))->assertNotFound();
        $this->assertSame('submitted', $foreign->fresh()->status);
    }

    public function test_booking_history_is_private_and_shows_empty_state_and_booking_details(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $caregiver = $this->caregiver();
        $booking = $this->makeBooking($user, $caregiver, ['booking_date' => '2026-11-29', 'start_time' => '10:00', 'end_time' => '12:00']);
        $this->makeBooking($other, $caregiver, ['booking_date' => '2026-11-30']);

        $this->get(route('bookings.history'))->assertRedirect(route('login'));
        $this->actingAs($user)->get(route('bookings.history'))->assertOk()->assertSee($caregiver->name)
            ->assertSee('29 Nov 2026')->assertSee('10:00')->assertSee('12:00')->assertSee('Diajukan')
            ->assertSee('belum dikonfirmasi')->assertDontSee('30 Nov 2026');
        $this->assertSame('submitted', $booking->fresh()->status);

        $emptyUser = User::factory()->create();
        $this->elder($emptyUser);
        $this->actingAs($emptyUser)->get(route('bookings.history'))->assertOk()->assertSee('Belum ada riwayat booking.');
    }

    public function test_dashboard_booking_counts_are_user_scoped_and_match_history_statuses(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $caregiver = $this->caregiver();
        foreach (['submitted', 'submitted', 'completed', 'cancelled'] as $status) {
            $this->makeBooking($user, $caregiver, ['status' => $status]);
        }
        $this->makeBooking($other, $caregiver, ['status' => 'submitted']);

        $this->actingAs($user)->get(route('dashboard'))->assertOk()
            ->assertSeeInOrder(['Diajukan', '2', 'Selesai', '1', 'Dibatalkan', '1']);
        $this->get(route('bookings.history'))->assertOk()->assertSee('Diajukan')->assertSee('Selesai')->assertSee('Dibatalkan')->assertDontSee($other->name);
    }

    public function test_dashboard_and_history_exclude_booking_with_mismatched_user_elder_pair(): void
    {
        $userA = User::factory()->create();
        $elderA = $this->elder($userA);
        $userB = User::factory()->create();
        $elderB = $this->elder($userB);
        $caregiver = $this->caregiver();
        $elderA->bookings()->create(['user_id' => $userA->id, 'caregiver_id' => $caregiver->id, 'booking_date' => '2026-11-29', 'start_time' => '10:00', 'end_time' => '12:00', 'status' => 'submitted']);
        $elderB->bookings()->create(['user_id' => $userA->id, 'caregiver_id' => $caregiver->id, 'booking_date' => '2026-11-29', 'start_time' => '10:00', 'end_time' => '12:00', 'status' => 'submitted']);

        $this->actingAs($userA)->get(route('dashboard'))->assertOk()->assertSeeInOrder(['Diajukan', '1', 'Selesai', '0', 'Dibatalkan', '0']);
        $this->get(route('bookings.history'))->assertOk()->assertSee($caregiver->name)->assertDontSee('30 Nov 2026');
        auth()->logout();
        $this->actingAs($userB)->get(route('dashboard'))->assertOk()->assertSee('Belum ada permintaan pendamping.');
        $this->get(route('bookings.history'))->assertOk()->assertSee('Belum ada riwayat booking.');
    }

    public function test_history_only_shows_complete_action_after_end_time_and_for_submitted_status(): void
    {
        $user = User::factory()->create();
        $caregiver = $this->caregiver();
        $this->makeBooking($user, $caregiver, ['booking_date' => '2026-11-28', 'start_time' => '08:30', 'end_time' => '09:00', 'status' => 'submitted']);
        $this->makeBooking($user, $caregiver, ['booking_date' => '2026-11-28', 'start_time' => '07:00', 'end_time' => '07:30', 'status' => 'submitted']);
        $this->makeBooking($user, $caregiver, ['status' => 'completed']);
        $this->makeBooking($user, $caregiver, ['status' => 'cancelled']);

        $this->actingAs($user)->get(route('bookings.history'))->assertOk()->assertSee('Tandai selesai');
        Carbon::setTestNow(Carbon::parse('2026-11-28 09:00:00'));
        $this->get(route('bookings.history'))->assertOk()->assertSee('Tandai selesai');
        Carbon::setTestNow(Carbon::parse('2026-11-28 08:00:00'));
        $response = $this->get(route('bookings.history'))->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'Tandai selesai'));
    }

    public function test_guest_cannot_open_booking_form_and_user_can_open_it_for_existing_caregiver(): void
    {
        $caregiver = $this->caregiver();
        $this->get(route('bookings.create', $caregiver))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->elder($user);
        $this->actingAs($user)->get(route('bookings.create', $caregiver))->assertOk()->assertSee($caregiver->name);
    }

    public function test_caregiver_directory_has_link_to_booking_history_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->elder($user);
        $response = $this->actingAs($user)->get(route('caregivers'))->assertOk()->assertSee('Riwayat Booking');
        $response->assertSee('href="'.route('bookings.history').'"', false);
    }

    public function test_unknown_caregiver_form_returns_404(): void
    {
        $user = User::factory()->create();
        $this->elder($user);
        $this->actingAs($user)->get('/pendamping/99999/booking')->assertNotFound();
    }

    public function test_user_without_elder_is_redirected_and_submission_is_not_saved(): void
    {
        $user = User::factory()->create();
        $caregiver = $this->caregiver();
        $this->actingAs($user)->get(route('bookings.create', $caregiver))->assertRedirect(route('elder'));
        $this->post(route('bookings.store'), $this->payload($caregiver))->assertRedirect(route('elder'));
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_submission_saves_valid_data_and_ignores_forged_ownership_and_status(): void
    {
        $user = User::factory()->create();
        $elder = $this->elder($user);
        $other = User::factory()->create();
        $otherElder = $this->elder($other);
        $caregiver = $this->caregiver();

        $this->actingAs($user)->post(route('bookings.store'), $this->payload($caregiver, [
            'user_id' => $other->id,
            'elder_id' => $otherElder->id,
            'status' => 'completed',
        ]))->assertRedirect(route('caregivers.show', $caregiver))
            ->assertSessionHas('success', 'Permintaan booking berhasil dicatat. Ketersediaan pendamping belum dikonfirmasi.');

        $booking = Booking::query()->where('caregiver_id', $caregiver->id)->sole();
        $this->assertSame($user->id, $booking->user_id);
        $this->assertSame($elder->id, $booking->elder_id);
        $this->assertSame($caregiver->id, $booking->caregiver_id);
        $this->assertSame('2026-11-29', $booking->booking_date->toDateString());
        $this->assertSame('10:00', substr($booking->start_time, 0, 5));
        $this->assertSame('12:00', substr($booking->end_time, 0, 5));
        $this->assertSame('submitted', $booking->status);
        $this->assertDatabaseMissing('bookings', ['user_id' => $other->id, 'elder_id' => $otherElder->id]);
    }

    public function test_submission_validates_caregiver_date_and_times(): void
    {
        $user = User::factory()->create();
        $this->elder($user);
        $caregiver = $this->caregiver();
        $this->actingAs($user);

        foreach ([
            ['booking_date' => '2026-11-27'],
            ['booking_date' => '2026-11-28', 'start_time' => '07:59'],
            ['start_time' => '10:00', 'end_time' => '10:00'],
            ['start_time' => '11:00', 'end_time' => '10:00'],
            ['booking_date' => 'not-a-date'],
            ['start_time' => 'invalid'],
            ['end_time' => 'invalid'],
            ['caregiver_id' => 99999],
        ] as $invalid) {
            $this->from(route('bookings.create', $caregiver))
                ->post(route('bookings.store'), $this->payload($caregiver, $invalid))
                ->assertRedirect(route('bookings.create', $caregiver));
        }

        $this->assertDatabaseCount('bookings', 0);
    }
}
