<div class="row">
    @if (flash()->message)
        <div class="col-md-12">
            <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
                {{ flash()->message }}
            </x-adminlte-alert>
        </div>
    @endif
    <div class="col-md-12">
        <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    <li class="pt-2 px-3">
                        <h3 class="card-title">Profil</h3>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="pill" href="#tabs-akun">Akun</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabs-akun">
                        <form>
                            <x-adminlte-input wire:model="name" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="name" label="Nama" />
                            <x-adminlte-input wire:model="username" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="username" label="Username" />
                            <x-adminlte-input wire:model="phone" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="phone" label="Phone" />
                            <x-adminlte-input wire:model="email" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="email" type="email" label="Email" />
                            <x-adminlte-input wire:model="password" fgroup-class="row" label-class="text-left col-3"
                                igroup-class="col-9" igroup-size="sm" name="password" type="password" label="Password"
                                placeholder="Isi apabila ingin merubah passowrd" />
                        </form>
                        <x-adminlte-button label="Simpan" wire:click="save"
                            wire:confirm="Apakah anda ingin menyimpan data profil {{ $user->name }} ?"
                            form="formUpdate" theme="warning" icon="fas fa-save" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
