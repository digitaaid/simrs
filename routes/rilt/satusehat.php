<?php

// Rute RILT: satusehat (mode RILT tanpa prefix /rilt/)

use App\Http\Controllers\Rilt\SatusehatRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:satusehat'])->group(function () {
    Route::get('satusehat/master-resource', [SatusehatRiltController::class, 'masterResource'])
        ->name('satusehat.master');
    Route::post('satusehat/master-resource/execute', [SatusehatRiltController::class, 'executeFhir'])
        ->name('satusehat.master.execute');

    Route::get('satusehat/patient', [SatusehatRiltController::class, 'patient'])
        ->name('satusehat.patient');
    Route::post('satusehat/patient/lookup', [SatusehatRiltController::class, 'patientLookup'])
        ->name('satusehat.patient.lookup');
    Route::post('satusehat/patient/sync', [SatusehatRiltController::class, 'patientSync'])
        ->name('satusehat.patient.sync');
    Route::get('satusehat/patient/create-payload', [SatusehatRiltController::class, 'patientCreatePayload'])
        ->name('satusehat.patient.create-payload');
    Route::post('satusehat/patient/create', [SatusehatRiltController::class, 'patientCreate'])
        ->name('satusehat.patient.create');
    Route::post('satusehat/patient/log-nik-access', [SatusehatRiltController::class, 'patientLogNikAccess'])
        ->name('satusehat.patient.log-nik-access');

    Route::get('satusehat/practitioner', [SatusehatRiltController::class, 'practitioner'])
        ->name('satusehat.practitioner');
    Route::post('satusehat/practitioner/lookup', [SatusehatRiltController::class, 'practitionerLookup'])
        ->name('satusehat.practitioner.lookup');
    Route::post('satusehat/practitioner/sync', [SatusehatRiltController::class, 'practitionerSync'])
        ->name('satusehat.practitioner.sync');
    Route::post('satusehat/practitioner/log-nik-access', [SatusehatRiltController::class, 'practitionerLogNikAccess'])
        ->name('satusehat.practitioner.log-nik-access');

    Route::get('satusehat/organization', [SatusehatRiltController::class, 'organization'])
        ->name('satusehat.organization');
    Route::post('satusehat/organization/lookup', [SatusehatRiltController::class, 'organizationLookup'])
        ->name('satusehat.organization.lookup');
    Route::post('satusehat/organization/sync', [SatusehatRiltController::class, 'organizationSync'])
        ->name('satusehat.organization.sync');
    Route::get('satusehat/organization/edit-payload', [SatusehatRiltController::class, 'organizationEditPayload'])
        ->name('satusehat.organization.edit-payload');
    Route::post('satusehat/organization/update', [SatusehatRiltController::class, 'organizationUpdate'])
        ->name('satusehat.organization.update');

    Route::get('satusehat/location', [SatusehatRiltController::class, 'location'])
        ->name('satusehat.location');
    Route::post('satusehat/location/lookup', [SatusehatRiltController::class, 'locationLookup'])
        ->name('satusehat.location.lookup');
    Route::post('satusehat/location/sync', [SatusehatRiltController::class, 'locationSync'])
        ->name('satusehat.location.sync');
    Route::get('satusehat/location/edit-payload', [SatusehatRiltController::class, 'locationEditPayload'])
        ->name('satusehat.location.edit-payload');
    Route::post('satusehat/location/update', [SatusehatRiltController::class, 'locationUpdate'])
        ->name('satusehat.location.update');

    Route::get('satusehat/encounter', [SatusehatRiltController::class, 'encounter'])
        ->name('satusehat.encounter');
    Route::get('satusehat/encounter/edit-payload', [SatusehatRiltController::class, 'encounterEditPayload'])
        ->name('satusehat.encounter.edit-payload');
    Route::post('satusehat/encounter/send', [SatusehatRiltController::class, 'encounterSend'])
        ->name('satusehat.encounter.send');
    Route::post('satusehat/encounter/update', [SatusehatRiltController::class, 'encounterUpdate'])
        ->name('satusehat.encounter.update');
    Route::get('satusehat/encounter/{idencounter}', [SatusehatRiltController::class, 'encounterEdit'])
        ->name('satusehat.encounter.edit');

    Route::get('satusehat/condition', [SatusehatRiltController::class, 'condition'])
        ->name('satusehat.condition');
    Route::post('satusehat/condition/create', [SatusehatRiltController::class, 'conditionCreate'])
        ->name('satusehat.condition.create');
    Route::post('satusehat/condition/lookup', [SatusehatRiltController::class, 'conditionLookup'])
        ->name('satusehat.condition.lookup');
    Route::post('satusehat/condition/sync', [SatusehatRiltController::class, 'conditionSync'])
        ->name('satusehat.condition.sync');

    Route::get('satusehat/pengaturan', [SatusehatRiltController::class, 'pengaturan'])
        ->name('pengaturan.satusehat.index');
    Route::post('satusehat/pengaturan', [SatusehatRiltController::class, 'updatePengaturan'])
        ->name('pengaturan.satusehat.update');
    Route::post('satusehat/pengaturan/reveal-credential', [SatusehatRiltController::class, 'revealPengaturanCredential'])
        ->name('pengaturan.satusehat.reveal-credential');
    Route::get('satusehat/pengaturan/wilayah', [SatusehatRiltController::class, 'wilayahOptions'])
        ->name('pengaturan.satusehat.wilayah');
    Route::post('satusehat/pengaturan/test-token', [SatusehatRiltController::class, 'testToken'])
        ->name('pengaturan.satusehat.test-token');
    Route::post('satusehat/pengaturan/test-koneksi', [SatusehatRiltController::class, 'testKoneksi'])
        ->name('pengaturan.satusehat.test-koneksi');
    Route::post('satusehat/pengaturan/test-patient', [SatusehatRiltController::class, 'testPatientByNik'])
        ->name('pengaturan.satusehat.test-patient');

    Route::redirect('rilt/satusehat/master-resource', '/satusehat/master-resource');
    Route::redirect('rilt/satusehat/patient', '/satusehat/patient');
    Route::redirect('rilt/satusehat/practitioner', '/satusehat/practitioner');
    Route::redirect('rilt/satusehat/organization', '/satusehat/organization');
    Route::redirect('rilt/satusehat/location', '/satusehat/location');
    Route::redirect('rilt/satusehat/encounter', '/satusehat/encounter');
    Route::redirect('rilt/satusehat/condition', '/satusehat/condition');
    Route::redirect('rilt/satusehat/pengaturan', '/satusehat/pengaturan');
});
