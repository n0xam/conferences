<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the home page shows the conference list', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(__('app.conference_list'));
});
