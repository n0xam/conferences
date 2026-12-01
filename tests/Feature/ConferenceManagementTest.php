<?php

use App\Models\Conference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows conference information to guests without administration actions', function () {
    $conference = Conference::factory()->create([
        'title' => 'Atvira konferencija',
        'description' => 'Viešas renginys.',
    ]);

    $this->get(route('conferences.index'))
        ->assertSee('Atvira konferencija')
        ->assertSee(__('app.view'))
        ->assertDontSee(__('app.add_conference'))
        ->assertDontSee(__('app.edit'));

    $this->get(route('conferences.show', $conference))
        ->assertSee('Viešas renginys.')
        ->assertSee(__('app.back'))
        ->assertDontSee(__('app.cancel'))
        ->assertDontSee(__('app.edit'));
});

it('shows conference administration actions to authenticated users', function () {
    $conference = Conference::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('conferences.index'))
        ->assertSee(__('app.add_conference'))
        ->assertSee(__('app.edit'))
        ->assertSee(__('app.delete'))
        ->assertSee(route('conferences.edit', $conference));
});

it('shows create and edit forms to authenticated users', function () {
    $conference = Conference::factory()->create([
        'title' => 'Redaguojamas renginys',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('conferences.create'))
        ->assertOk()
        ->assertSee(__('app.add_conference'))
        ->assertSee('name="title"', false);

    $this->get(route('conferences.edit', $conference))
        ->assertOk()
        ->assertSee(__('app.edit_conference'))
        ->assertSee('value="Redaguojamas renginys"', false);
});

it('redirects guests away from conference administration actions', function () {
    $conference = Conference::factory()->create();

    $this->get(route('conferences.create'))->assertRedirect(route('login'));
    $this->get(route('conferences.edit', $conference))->assertRedirect(route('login'));
    $this->post(route('conferences.store'), conferenceData())->assertRedirect(route('login'));
    $this->put(route('conferences.update', $conference), conferenceData())->assertRedirect(route('login'));
    $this->delete(route('conferences.destroy', $conference))->assertRedirect(route('login'));

    $this->assertModelExists($conference);
});

it('creates a conference from valid administrator input', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('conferences.store'), conferenceData())
        ->assertRedirect(route('conferences.show', Conference::query()->where('title', 'Laravel diena')->first()));

    $this->assertDatabaseHas('conferences', [
        'title' => 'Laravel diena',
        'description' => 'Praktinė konferencija apie Laravel.',
        'date' => '2027-04-12 00:00:00',
        'address' => 'Vilnius',
    ]);
});

it('shows Lithuanian validation errors and does not create an incomplete conference', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('conferences.store'), [])
        ->assertSessionHasErrors(['title', 'description', 'date', 'address'])
        ->assertSessionHasErrors([
            'title' => 'Laukas „pavadinimas“ yra privalomas.',
        ]);

    $this->assertDatabaseCount('conferences', 0);
});

it('rejects a conference with an invalid date', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('conferences.store'), conferenceData(['date' => 'not-a-date']))
        ->assertSessionHasErrors('date');

    $this->assertDatabaseCount('conferences', 0);
});

it('updates an existing conference with validated input', function () {
    $conference = Conference::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put(route('conferences.update', $conference), conferenceData(['title' => 'Atnaujinta konferencija']))
        ->assertRedirect(route('conferences.show', $conference));

    $this->assertDatabaseHas('conferences', [
        'id' => $conference->id,
        'title' => 'Atnaujinta konferencija',
    ]);
});

it('deletes a conference when an administrator confirms the action', function () {
    $conference = Conference::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('conferences.destroy', $conference))
        ->assertRedirect(route('conferences.index'));

    $this->assertModelMissing($conference);
});

it('authenticates an administrator with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'secret-password',
    ]);

    $this->post(route('login.store'), [
        'email' => 'admin@example.com',
        'password' => 'secret-password',
    ])
        ->assertRedirect(route('home'))
        ->assertSessionHas('success', __('app.login_success'));

    $this->assertAuthenticatedAs($user);
});

it('shows the translated login form to guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee(__('app.email'))
        ->assertSee(__('app.password'));
});

it('rejects invalid login credentials', function () {
    User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'secret-password',
    ]);

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out an authenticated administrator', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

it('escapes conference text before displaying it', function () {
    $conference = Conference::factory()->create([
        'title' => '<script>alert(1)</script>',
    ]);

    $this->get(route('conferences.show', $conference))
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

/**
 * @return array{title: string, description: string, date: string, address: string}
 */
function conferenceData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Laravel diena',
        'description' => 'Praktinė konferencija apie Laravel.',
        'date' => '2027-04-12',
        'address' => 'Vilnius',
    ], $overrides);
}
