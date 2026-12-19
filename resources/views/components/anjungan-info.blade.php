<div class="kiosk-panel">
    <div class="kiosk-panel-header">
        <span><i class="fas fa-qrcode mr-2"></i>Check-In &amp; Informasi Antrian</span>
        <span class="badge badge-light px-2 py-1" style="font-size: 0.78rem; color: var(--ks-blue-dark);">SCAN / INPUT</span>
    </div>
    <div class="kiosk-panel-body d-flex flex-column justify-content-between">
        <div>
            <label for="kodebooking" class="font-weight-bold mb-2 d-block" style="font-size: 0.98rem;">
                Scan QR Code Antrian atau Masukkan Kode Booking
            </label>
            <div class="input-group input-group-lg mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white border-right-0" style="color: var(--ks-green);">
                        <i class="fas fa-qrcode"></i>
                    </span>
                </div>
                <input type="text" id="kodebooking" name="kodebooking" class="form-control border-left-0"
                    placeholder="Contoh: 20261118A001" autocomplete="off">
                <div class="input-group-append">
                    <button type="button" name="btn_checkin" id="btn_checkin" class="btn btn-anjungan-primary font-weight-bold px-4">
                        <i class="fas fa-check-circle mr-1"></i> Check-In
                    </button>
                </div>
            </div>

            <div class="row text-center py-2 align-items-center">
                <div class="col-6">
                    <img src="{{ asset(config('adminlte.anjungan_qr', 'bpjs/qrantrian.png')) }}"
                        class="img-fluid rounded shadow-sm border p-2 bg-white" style="max-height: 155px;" alt="QR Antrian">
                </div>
                <div class="col-6">
                    <img src="{{ asset(config('adminlte.anjungan_img_info', 'img/image-placeholder.jpg')) }}"
                        class="img-fluid rounded shadow-sm border p-2 bg-white" style="max-height: 155px;" alt="Informasi Klinik">
                </div>
            </div>
        </div>

        <ul class="kiosk-step-list">
            <li>
                <span class="kiosk-step-num">1</span>
                <span>Pilih kategori pasien (<strong>Anjungan Mandiri</strong>, <strong>BPJS</strong>, atau <strong>Umum</strong>) di sebelah kiri.</span>
            </li>
            <li>
                <span class="kiosk-step-num">2</span>
                <span>Untuk peserta <strong>Mobile JKN</strong>, silakan langsung scan barcode atau masukkan kode booking di atas.</span>
            </li>
            <li>
                <span class="kiosk-step-num">3</span>
                <span>Ambil karcis antrian tercetak dan tunggu panggilan nomor Anda di ruang tunggu.</span>
            </li>
        </ul>
    </div>
</div>
