<?php

namespace Tests\Feature;

use Tests\TestCase;

class FormFeedbackTest extends TestCase
{
    public function test_category_form_preserves_valid_text_after_a_rejected_name(): void
    {
        $this->from('/categories/create')->post('/categories', [
            'name' => ['Brakes'],
            'description' => 'Pads & discs',
        ])->assertRedirect('/categories/create')->assertSessionHasErrors('name');

        $this->get('/categories/create')
            ->assertOk()
            ->assertSee('invalid-feedback')
            ->assertSee('Pads &amp; discs', false);
    }

    public function test_supplier_form_redisplays_the_name_when_email_is_not_text(): void
    {
        $this->from('/suppliers/create')->post('/suppliers', [
            'name' => 'Parts <West>',
            'email' => ['sales@example.org'],
        ])->assertRedirect('/suppliers/create')->assertSessionHasErrors('email');

        $this->get('/suppliers/create')
            ->assertOk()
            ->assertSee('invalid-feedback')
            ->assertSee('Parts &lt;West&gt;', false);
    }

    public function test_invalid_supplier_sort_does_not_redirect_back_to_the_invalid_url(): void
    {
        $url = '/suppliers?sort=unknown';

        $this->from($url)->get($url)
            ->assertRedirect('/suppliers')
            ->assertSessionHasErrors('sort');
    }
}
