<div>
    @if (flash()->message)
        <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
            {{ flash()->message }}
        </x-adminlte-alert>
    @endif
    @if ($formimport)
        <x-adminlte-card title="Import Bed" theme="secondary">
            <x-adminlte-input-file wire:model='fileimport' name="fileimport"
                placeholder="{{ $fileimport ? $fileimport->getClientOriginalName() : 'Pilih File Bed' }}" igroup-size="sm"
                label="File Import" />
            <x-slot name="footerSlot">
                <x-adminlte-button class="btn-sm" wire:click='import' class="mr-auto btn-sm" icon="fas fa-save"
                    theme="success" label="Import" wire:confirm='Apakah anda yakin akan mengimport data bed ?' />
                <x-adminlte-button theme="danger" wire:click='importform' class="btn-sm" icon="fas fa-times"
                    label="Tutup" data-dismiss="modal" />
            </x-slot>
        </x-adminlte-card>
    @endif
    @if ($form)
        <x-adminlte-card title="Formulir Bed Rawat Inap" theme="primary">
            <input type="hidden" name="id" wire:model='id'>
            <x-adminlte-select wire:model='kamar_id' igroup-size="sm" fgroup-class="row" label-class="text-right col-4"
                igroup-class="col-8" name="kamar_id" label="Kamar/Ruangan">
                <option value=null disabled selected>--Pilih Unit--</option>
                @foreach ($kamars as $kamars)
                    <option value="{{ $kamars->id }}">{{ $kamars->namaruang }}</option>
                @endforeach
            </x-adminlte-select>
            <x-adminlte-input wire:model="nomorbed" fgroup-class="row" label-class="text-right col-4"
                igroup-class="col-8" igroup-size="sm" name="nomorbed" label="Nomor Bed" />
            <x-slot name="footerSlot">
                <x-adminlte-button label="Simpan" class="btn-sm" icon="fas fa-save" wire:click="store"
                    wire:confirm="Apakah anda ingin menyimpan data kamar ?" theme="success" />
                <x-adminlte-button wire:click='tambah' class="btn-sm" label="Tutup" theme="danger"
                    icon="fas fa-times" />
            </x-slot>
        </x-adminlte-card>
    @endif
    <x-adminlte-card title="Bed Rawat Inap" theme="secondary">
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-button wire:click='tambah' class="btn-sm mb-2" title="Tambah Bed" theme="success"
                    icon="fas fa-folder-plus" />
                <x-adminlte-button wire:click='export'
                    wire:confirm='Apakah anda yakin akan mendownload file saat ini ? ' class="btn-sm mb-2"
                    title="Export" theme="primary" icon="fas fa-file-export" />
                <x-adminlte-button wire:click='importform' class="btn-sm mb-2" title="Import" theme="primary"
                    icon="fas fa-file-import" />
            </div>
            <div class="col-md-6">
                <x-adminlte-input wire:model.live.debounce.500ms="search" name="search" placeholder="Pencarian" igroup-size="sm">
                    <x-slot name="prependSlot">
                        <div class="input-group-text text-primary">
                            <i class="fas fa-search"></i>
                        </div>
                    </x-slot>
                </x-adminlte-input>
            </div>
        </div>
        <table class="table text-nowrap table-sm table-hover table-bordered mb-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No Bed</th>
                    <th>Kamar</th>
                    <th>Pria</th>
                    <th>Wanita</th>
                    <th>Status</th>
                    <th>Action</th>
                    <th>Updated</th>
                    <th>PIC</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($beds as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nomorbed }}</td>
                        <td>{{ $item->namaruang }}</td>
                        <td>{{ $item->bedpria }}</td>
                        <td>{{ $item->bedwanita }}</td>
                        <td>
                            @if ($item->status)
                                <x-adminlte-button wire:click='terisi({{ $item->id }})' class="btn-xs"
                                    theme="danger" label="Terisi" />
                            @else
                                <x-adminlte-button wire:click='terisi({{ $item->id }})' class="btn-xs"
                                    theme="success" label="Kosong" />
                            @endif
                        </td>
                        <td>
                            <x-adminlte-button wire:click='edit({{ $item->id }})' class="btn-xs" theme="warning"
                                icon="fas fa-edit" />
                            <x-adminlte-button wire:click='hapus({{ $item->id }})'
                                wire:confirm='Apakah anda yakin akan menghapus data tersebut ?' class="btn-xs"
                                theme="danger" icon="fas fa-trash" />
                        </td>
                        <td>{{ $item->updated_at }}</td>
                        <td>{{ $item->pic }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-adminlte-card>

</div>
