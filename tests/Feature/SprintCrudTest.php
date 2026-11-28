<?php

namespace Tests\Feature;

use App\Models\Sprint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SprintCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_sprint_list_and_detail_pages_are_available(): void
    {
        $sprint = Sprint::create([
            'name' => 'Release readiness',
            'goal' => 'Prepare the next release.',
            'starts_on' => '2026-10-12',
            'ends_on' => '2026-10-23',
            'status' => 'active',
        ]);

        $this->get(route('sprints.index'))
            ->assertOk()
            ->assertSee('Release readiness');

        $this->get(route('sprints.create'))
            ->assertOk()
            ->assertSee('Plan a sprint');

        $this->get(route('sprints.edit', $sprint))
            ->assertOk()
            ->assertSee('Release readiness');

        $this->get(route('sprints.show', $sprint))
            ->assertOk()
            ->assertSee('Prepare the next release.');
    }

    public function test_a_sprint_can_be_created_updated_and_deleted(): void
    {
        $payload = [
            'name' => 'Sprint 12',
            'goal' => 'Ship the reporting dashboard.',
            'starts_on' => '2026-10-12',
            'ends_on' => '2026-10-23',
            'status' => 'planned',
        ];

        $this->post(route('sprints.store'), $payload)
            ->assertRedirect();

        $sprint = Sprint::firstOrFail();
        $this->assertDatabaseHas('sprints', [
            'id' => $sprint->id,
            'name' => $payload['name'],
            'goal' => $payload['goal'],
            'starts_on' => '2026-10-12 00:00:00',
            'ends_on' => '2026-10-23 00:00:00',
            'status' => $payload['status'],
        ]);

        $this->put(route('sprints.update', $sprint), [
            ...$payload,
            'name' => 'Sprint 12 — Reporting',
            'status' => 'active',
        ])->assertRedirect(route('sprints.show', $sprint));

        $this->assertDatabaseHas('sprints', [
            'id' => $sprint->id,
            'name' => 'Sprint 12 — Reporting',
            'status' => 'active',
        ]);

        $this->delete(route('sprints.destroy', $sprint))
            ->assertRedirect(route('sprints.index'));

        $this->assertDatabaseMissing('sprints', ['id' => $sprint->id]);
    }

    public function test_sprint_dates_must_be_valid_and_in_order(): void
    {
        $this->from(route('sprints.create'))
            ->post(route('sprints.store'), [
                'name' => 'Invalid sprint',
                'starts_on' => '2026-10-24',
                'ends_on' => '2026-10-23',
                'status' => 'planned',
            ])
            ->assertSessionHasErrors(['ends_on']);

        $this->assertDatabaseCount('sprints', 0);
    }

    public function test_monthly_report_filters_sprints_and_shows_feature_goals(): void
    {
        Sprint::create([
            'name' => 'Sprint October',
            'goal' => 'Add monthly reporting.',
            'starts_on' => '2026-10-12',
            'ends_on' => '2026-10-23',
            'status' => 'completed',
        ]);

        Sprint::create([
            'name' => 'Sprint November',
            'goal' => 'Add export feature.',
            'starts_on' => '2026-11-02',
            'ends_on' => '2026-11-13',
            'status' => 'active',
        ]);

        $this->get(route('reports', ['month' => '2026-10']))
            ->assertOk()
            ->assertSee('October 2026 Sprint Report')
            ->assertSee('Sprint October')
            ->assertSee('Add monthly reporting.')
            ->assertDontSee('Sprint November');
    }
}
