<div class="row">
    <div class="col-lg-3 col-6">
        <x-adminlte-small-box title="{{ $obataktif ?? 0 }}" text="Semua Obat Aktif" theme="success"
            icon="fas fa-pills" url="{{ route('obat.index') }}" url-text="Tampilkan Semua" />
    </div>
    <div class="col-lg-3 col-6">
        <x-adminlte-small-box title="{{ $stokterbatas ?? 0 }}" text="Stok Obat Minimum" theme="warning"
            icon="fas fa-exclamation-triangle" url="{{ route('obat.index') }}?filter=minimum" url-text="Lihat Detail" />
    </div>
    <div class="col-lg-3 col-6">
        <x-adminlte-small-box title="{{ $stokminus ?? 0 }}" text="Stok Obat Minus" theme="danger"
            icon="fas fa-minus-circle" url="{{ route('obat.index') }}?filter=minus" url-text="Lihat Detail" />
    </div>
    <div class="col-lg-3 col-6">
        <x-adminlte-small-box title="{{ ($nearExpired ?? 0) + ($sudahExpired ?? 0) }}"
            text="Dekat ED (<90 Hr: {{ $nearExpired ?? 0 }}) / Exp ({{ $sudahExpired ?? 0 }})"
            theme="info" icon="fas fa-calendar-times" url="{{ route('obat.index') }}?filter=near_ed" url-text="Lihat Detail" />
    </div>
</div>
