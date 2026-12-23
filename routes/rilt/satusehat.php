<?php

// Rute RILT: satusehat

use App\Http\Controllers\Rilt\SatusehatRiltController;
use Illuminate\Support\Facades\Route;

Route::middleware(['can:satusehat'])->group(function () {
    Route::get('rilt/satusehat/master-resource', [SatusehatRiltController::class, 'masterResource'])
        ->name('rilt.satusehat.master');
    Route::post('rilt/satusehat/master-resource/execute', [SatusehatRiltController::class, 'executeFhir'])
        ->name('rilt.satusehat.master.execute');

    Route::get('rilt/satusehat/patient', [SatusehatRiltController::class, 'patient'])
        ->name('rilt.satusehat.patient');
    Route::post('rilt/satusehat/patient/lookup', [SatusehatRiltController::class, 'patientLookup'])
        ->name('rilt.satusehat.patient.lookup');
    Route::post('rilt/satusehat/patient/sync', [SatusehatRiltController::class, 'patientSync'])
        ->name('rilt.satusehat.patient.sync');
    Route::get('rilt/satusehat/patient/create-payload', [SatusehatRiltController::class, 'patientCreatePayload'])
        ->name('rilt.satusehat.patient.create-payload');
    Route::post('rilt/satusehat/patient/create', [SatusehatRiltController::class, 'patientCreate'])
        ->name('rilt.satusehat.patient.create');
    Route::post('rilt/satusehat/patient/log-nik-access', [SatusehatRiltController::class, 'patientLogNikAccess'])
        ->name('rilt.satusehat.patient.log-nik-access');

    Route::get('rilt/satusehat/practitioner', [SatusehatRiltController::class, 'practitioner'])
        ->name('rilt.satusehat.practitioner');
    Route::post('rilt/satusehat/practitioner/lookup', [SatusehatRiltController::class, 'practitionerLookup'])
        ->name('rilt.satusehat.practitioner.lookup');
    Route::post('rilt/satusehat/practitioner/sync', [SatusehatRiltController::class, 'practitionerSync'])
        ->name('rilt.satusehat.practitioner.sync');
    Route::post('rilt/satusehat/practitioner/log-nik-access', [SatusehatRiltController::class, 'practitionerLogNikAccess'])
        ->name('rilt.satusehat.practitioner.log-nik-access');

    Route::get('rilt/satusehat/organization', [SatusehatRiltController::class, 'organization'])
        ->name('rilt.satusehat.organization');
    Route::post('rilt/satusehat/organization/lookup', [SatusehatRiltController::class, 'organizationLookup'])
        ->name('rilt.satusehat.organization.lookup');
    Route::post('rilt/satusehat/organization/sync', [SatusehatRiltController::class, 'organizationSync'])
        ->name('rilt.satusehat.organization.sync');
    Route::get('rilt/satusehat/organization/edit-payload', [SatusehatRiltController::class, 'organizationEditPayload'])
        ->name('rilt.satusehat.organization.edit-payload');
    Route::post('rilt/satusehat/organization/update', [SatusehatRiltController::class, 'organizationUpdate'])
        ->name('rilt.satusehat.organization.update');

    Route::get('rilt/satusehat/location', [SatusehatRiltController::class, 'location'])
        ->name('rilt.satusehat.location');
    Route::post('rilt/satusehat/location/lookup', [SatusehatRiltController::class, 'locationLookup'])
        ->name('rilt.satusehat.location.lookup');
    Route::post('rilt/satusehat/location/sync', [SatusehatRiltController::class, 'locationSync'])
        ->name('rilt.satusehat.location.sync');
    Route::get('rilt/satusehat/location/edit-payload', [SatusehatRiltController::class, 'locationEditPayload'])
        ->name('rilt.satusehat.location.edit-payload');
    Route::post('rilt/satusehat/location/update', [SatusehatRiltController::class, 'locationUpdate'])
        ->name('rilt.satusehat.location.update');

    Route::get('rilt/satusehat/encounter', [SatusehatRiltController::class, 'encounter'])
        ->name('rilt.satusehat.encounter');
    Route::get('rilt/satusehat/encounter/edit-payload', [SatusehatRiltController::class, 'encounterEditPayload'])
        ->name('rilt.satusehat.encounter.edit-payload');
    Route::post('rilt/satusehat/encounter/send', [SatusehatRiltController::class, 'encounterSend'])
        ->name('rilt.satusehat.encounter.send');
    Route::post('rilt/satusehat/encounter/update', [SatusehatRiltController::class, 'encounterUpdate'])
        ->name('rilt.satusehat.encounter.update');
    Route::get('rilt/satusehat/encounter/{idencounter}', [SatusehatRiltController::class, 'encounterEdit'])
        ->name('rilt.satusehat.encounter.edit');

    Route::get('rilt/satusehat/condition', [SatusehatRiltController::class, 'condition'])
        ->name('rilt.satusehat.condition');
    Route::post('rilt/satusehat/condition/create', [SatusehatRiltController::class, 'conditionCreate'])
        ->name('rilt.satusehat.condition.create');
    Route::post('rilt/satusehat/condition/lookup', [SatusehatRiltController::class, 'conditionLookup'])
        ->name('rilt.satusehat.condition.lookup');
    Route::post('rilt/satusehat/condition/sync', [SatusehatRiltController::class, 'conditionSync'])
        ->name('rilt.satusehat.condition.sync');

    Route::get('rilt/satusehat/pengaturan', [SatusehatRiltController::class, 'pengaturan'])
        ->name('rilt.satusehat.pengaturan');
    Route::post('rilt/satusehat/pengaturan', [SatusehatRiltController::class, 'updatePengaturan'])
        ->name('rilt.satusehat.pengaturan.update');
    Route::post('rilt/satusehat/pengaturan/reveal-credential', [SatusehatRiltController::class, 'revealPengaturanCredential'])
        ->name('rilt.satusehat.pengaturan.reveal-credential');
    Route::get('rilt/satusehat/pengaturan/wilayah', [SatusehatRiltController::class, 'wilayahOptions'])
        ->name('rilt.satusehat.pengaturan.wilayah');
    Route::post('rilt/satusehat/pengaturan/test-token', [SatusehatRiltController::class, 'testToken'])
        ->name('rilt.satusehat.pengaturan.test-token');
    Route::post('rilt/satusehat/pengaturan/test-koneksi', [SatusehatRiltController::class, 'testKoneksi'])
        ->name('rilt.satusehat.pengaturan.test-koneksi');
    Route::post('rilt/satusehat/pengaturan/test-patient', [SatusehatRiltController::class, 'testPatientByNik'])
        ->name('rilt.satusehat.pengaturan.test-patient');
});
