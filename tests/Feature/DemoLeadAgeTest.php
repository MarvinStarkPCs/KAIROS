<?php

use App\Models\DemoLead;
use App\Models\User;
use Spatie\Permission\Models\Permission;

function demoLeadAdmin(): User
{
    Permission::findOrCreate('ver_demo_leads', 'web');
    $admin = User::factory()->create();
    $admin->givePermissionTo('ver_demo_leads');

    return $admin;
}

function makeDemoLead(array $overrides = []): DemoLead
{
    return DemoLead::create(array_merge([
        'name' => 'María Gómez',
        'email' => 'maria@kairos.test',
        'phone' => '3001234567',
        'is_for_child' => true,
        'child_name' => 'Sofía',
        'instrument' => 'Piano',
        'status' => 'pending',
    ], $overrides));
}

test('el admin registra y corrige la edad del niño en un demo lead', function () {
    $admin = demoLeadAdmin();
    $lead = makeDemoLead();

    $this->actingAs($admin)
        ->patch(route('admin.demo-leads.update-age', $lead), ['student_age' => 8])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($lead->fresh()->student_age)->toBe(8);

    // Dejarla vacía la borra.
    $this->actingAs($admin)
        ->patch(route('admin.demo-leads.update-age', $lead), ['student_age' => ''])
        ->assertSessionHasNoErrors();

    expect($lead->fresh()->student_age)->toBeNull();
});

test('la edad del demo lead debe ser un entero entre 3 y 99', function ($age) {
    $admin = demoLeadAdmin();
    $lead = makeDemoLead(['student_age' => 10]);

    $this->actingAs($admin)
        ->patch(route('admin.demo-leads.update-age', $lead), ['student_age' => $age])
        ->assertSessionHasErrors('student_age');

    expect($lead->fresh()->student_age)->toBe(10);
})->with([2, 100, 'ocho', 7.5]);

test('sin permiso no se puede editar la edad', function () {
    Permission::findOrCreate('ver_demo_leads', 'web');
    $user = User::factory()->create();
    $lead = makeDemoLead();

    $this->actingAs($user)
        ->patch(route('admin.demo-leads.update-age', $lead), ['student_age' => 8])
        ->assertForbidden();

    expect($lead->fresh()->student_age)->toBeNull();
});

test('el formulario público guarda la edad solo cuando la clase es para un hijo/a', function () {
    $this->post(route('demo.lead.store'), [
        'name' => 'Carlos Ruiz',
        'email' => 'carlos@kairos.test',
        'phone' => '3007654321',
        'is_for_child' => true,
        'child_name' => 'Mateo',
        'student_age' => 9,
        'instrument' => 'Guitarra',
    ])->assertSessionHasNoErrors();

    $this->post(route('demo.lead.store'), [
        'name' => 'Ana Pérez',
        'email' => 'ana@kairos.test',
        'phone' => '3001112233',
        'is_for_child' => false,
        'student_age' => 30,
        'instrument' => 'Canto',
    ])->assertSessionHasNoErrors();

    expect(DemoLead::where('email', 'carlos@kairos.test')->value('student_age'))->toBe(9)
        ->and(DemoLead::where('email', 'ana@kairos.test')->value('student_age'))->toBeNull();
});
