# Standar Date Picker Format Indonesia (Tampilan Lokal, Nilai ISO `Y-m-d`)

- **Tampilan UI**: Format Bahasa Indonesia (`19 November 2026`) memakai `Carbon::parse(...)->translatedFormat('d F Y')` di Blade dan `Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })` di JS.
- **Nilai Kirim (`name="..."`)**: Wajib selalu `YYYY-MM-DD` (`Y-m-d`) agar kompatibel dengan API VClaim BPJS dan kolom `DATE`/`DATETIME`.

## Pola Dual-Input + Native Calendar Popup (`showPicker`)

```blade
@php
    $tglDefault = $kunjungan->tgl_keluar ? \Carbon\Carbon::parse($kunjungan->tgl_keluar)->format('Y-m-d') : now()->format('Y-m-d');
    $tglFormatted = $tglDefault ? \Carbon\Carbon::parse($tglDefault)->translatedFormat('d F Y') : '';
@endphp
<div class="form-group mb-2">
    <label class="small font-weight-bold mb-1">Tanggal Pulang</label>
    <div class="input-group input-group-sm">
        <input type="text" id="tglPulang_display" class="form-control form-control-sm bg-white" readonly
            style="cursor: pointer;" placeholder="Pilih Tanggal Pulang" value="{{ $tglFormatted }}"
            onclick="triggerDatePicker('tglPulang_picker')">
        <input type="hidden" name="tglPulang" id="tglPulang" value="{{ $tglDefault }}">
        <input type="date" id="tglPulang_picker" value="{{ $tglDefault }}"
            style="position: absolute; opacity: 0; width: 0; height: 0; border: none; padding: 0; pointer-events: none;"
            onchange="syncDateInput('tglPulang_picker', 'tglPulang', 'tglPulang_display')">
        <div class="input-group-append">
            <button type="button" class="btn btn-default btn-sm"
                onclick="triggerDatePicker('tglPulang_picker')" title="Pilih Tanggal">
                <i class="fas fa-calendar-alt text-primary"></i>
            </button>
        </div>
    </div>
</div>
```

## Helper JavaScript Standar

```javascript
function triggerDatePicker(pickerId) {
    var picker = document.getElementById(pickerId);
    if (!picker) return;
    if (typeof picker.showPicker === 'function') {
        picker.showPicker();
    } else {
        picker.focus();
        picker.click();
    }
}

function syncDateInput(pickerId, hiddenId, displayId) {
    var picker = document.getElementById(pickerId);
    var hidden = document.getElementById(hiddenId);
    var display = document.getElementById(displayId);
    if (!picker || !hidden || !display) return;

    var val = picker.value;
    hidden.value = val;
    if (val) {
        var parts = val.split('-');
        if (parts.length === 3) {
            var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
            display.value = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(d);
            return;
        }
    }
    display.value = '';
}
```

## Normalisasi di Controller (Defense-in-depth)

```php
if ($request->tglPulang) {
    try {
        $request['tglPulang'] = Carbon::parse($request->tglPulang)->format('Y-m-d');
    } catch (\Exception $e) {}
}
```
