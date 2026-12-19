import { useState } from 'react';
import AppLayout from '@/layouts/AppLayout';
import {
    AdminlteAlert,
    AdminlteButton,
    AdminlteCallout,
    AdminlteCard,
    AdminlteDataTable,
    AdminlteDateRange,
    AdminlteInfoBox,
    AdminlteInput,
    AdminlteInputColor,
    AdminlteInputDate,
    AdminlteInputFile,
    AdminlteInputFileKrajee,
    AdminlteInputSlider,
    AdminlteInputSwitch,
    AdminlteModal,
    AdminlteNavbarDarkmodeWidget,
    AdminlteNavbarNotification,
    AdminlteProfileColItem,
    AdminlteProfileRowItem,
    AdminlteProfileWidget,
    AdminlteProgress,
    AdminlteSelect,
    AdminlteSelect2,
    AdminlteSelectBs,
    AdminlteSmallBox,
    AdminlteTextEditor,
    AdminlteTextarea,
    type DateRangeValue,
} from '@/components/adminlte';
import {
    CheckCircle2Icon,
    StethoscopeIcon,
    UsersIcon,
} from '@/components/layout/Icons';

const POLI_OPTIONS = [
    { value: 'INT', label: 'Poli Penyakit Dalam' },
    { value: 'ANA', label: 'Poli Anak' },
    { value: 'OBG', label: 'Poli Kandungan & Kebidanan' },
    { value: 'BED', label: 'Poli Bedah Umum' },
    { value: 'MAT', label: 'Poli Mata' },
];

const SAMPLE_ROWS = [
    { rm: '00-12-34', nama: 'Budi Santoso', poli: 'Penyakit Dalam', status: 'Selesai' },
    { rm: '00-12-35', nama: 'Siti Aminah', poli: 'Anak', status: 'Menunggu' },
    { rm: '00-12-36', nama: 'Ahmad Fauzi', poli: 'Bedah Umum', status: 'Diperiksa' },
    { rm: '00-12-37', nama: 'Dewi Lestari', poli: 'Mata', status: 'Selesai' },
];

export default function RiltAdminlteShowcase() {
    const [poli, setPoli] = useState<string | string[]>('INT');
    const [multiPoli, setMultiPoli] = useState<string | string[]>(['INT', 'ANA']);
    const [dateRange, setDateRange] = useState<DateRangeValue>({
        startDate: '2026-12-01',
        endDate: '2026-12-18',
    });
    const [bpjsAktif, setBpjsAktif] = useState(true);
    const [sliderVal, setSliderVal] = useState(75);
    const [colorVal, setColorVal] = useState('#0f766e');
    const [modalOpen, setModalOpen] = useState(false);

    return (
        <AppLayout
            title="Katalog Komponen AdminLTE RILT"
            subtitle="Komponen reusable bergaya AdminLTE untuk mode Inertia + React + Tailwind"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'AdminLTE Components' },
            ]}
            headerActions={
                <div className="flex items-center gap-2">
                    <AdminlteNavbarNotification
                        notifications={[
                            {
                                id: 1,
                                text: 'Pasien baru terdaftar di Poli Dalam',
                                time: '2 menit lalu',
                                icon: <UsersIcon className="h-4 w-4" />,
                            },
                            {
                                id: 2,
                                text: 'Bridging BPJS VClaim aktif',
                                time: '10 menit lalu',
                                icon: <CheckCircle2Icon className="h-4 w-4" />,
                            },
                        ]}
                    />
                    <AdminlteNavbarDarkmodeWidget />
                </div>
            }
        >
            <div className="space-y-6">
                {/* Widgets: SmallBox & InfoBox */}
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <AdminlteSmallBox
                        title="148"
                        text="Kunjungan Rajal Hari Ini"
                        theme="teal"
                        icon={<UsersIcon className="h-10 w-10" />}
                        url="/rilt/rajal/pendaftaran"
                        urlText="Buka Pendaftaran"
                    />
                    <AdminlteSmallBox
                        title="32"
                        text="Pasien IGD Aktif"
                        theme="danger"
                        icon={<StethoscopeIcon className="h-10 w-10" />}
                        url="/rilt"
                    />
                    <AdminlteInfoBox
                        title="Klaim Terverifikasi"
                        text="84%"
                        icon={<CheckCircle2Icon className="h-6 w-6" />}
                        iconTheme="success"
                        progress={84}
                        description="Target bulan berjalan 90%"
                    />
                    <AdminlteInfoBox
                        title="Bed Terisi (BOR)"
                        text="112 / 140"
                        theme="primary"
                        icon={<UsersIcon className="h-6 w-6" />}
                        progress={80}
                        description="Update realtime ruang rawat"
                    />
                </div>

                {/* Alert & Callout */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <AdminlteAlert
                        theme="success"
                        title="Komponen AdminLTE Siap Dipakai"
                        dismissable
                    >
                        Semua 29 komponen AdminLTE (Form, Widget, Tool, Layout) telah
                        tersedia di <code>@/components/adminlte</code> tanpa dependensi
                        jQuery.
                    </AdminlteAlert>

                    <AdminlteCallout theme="info" title="Catatan Migrasi Cepat">
                        Nama prop seperti <code>theme</code>, <code>igSize</code>,{' '}
                        <code>prependSlot</code>, <code>appendSlot</code>,{' '}
                        <code>collapsible</code>, dan <code>footerSlot</code> dipertahankan
                        agar familiar bagi tim Blade AdminLTE.
                    </AdminlteCallout>
                </div>

                {/* Card + Form Components */}
                <AdminlteCard
                    title="Form Components (AdminLTE RILT)"
                    theme="teal"
                    themeMode="outline"
                    collapsible
                    maximizable
                    footerSlot={
                        <div className="flex flex-wrap items-center justify-end gap-2">
                            <AdminlteButton
                                theme="default"
                                label="Buka Modal"
                                onClick={() => setModalOpen(true)}
                            />
                            <AdminlteButton
                                theme="teal"
                                label="Simpan Contoh"
                                onClick={() => setModalOpen(true)}
                            />
                        </div>
                    }
                >
                    <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <AdminlteInput
                            name="no_rm"
                            label="No. Rekam Medis"
                            placeholder="00-12-34"
                            required
                            prependSlot={<span>RM</span>}
                        />
                        <AdminlteSelect
                            name="jenis_kunjungan"
                            label="Jenis Kunjungan"
                            options={[
                                { value: 'rajal', label: 'Rawat Jalan' },
                                { value: 'ranap', label: 'Rawat Inap' },
                                { value: 'igd', label: 'IGD' },
                            ]}
                            emptyOption="-- Pilih Jenis --"
                        />
                        <AdminlteSelect2
                            name="poli_tujuan"
                            label="Poli Tujuan (Select2)"
                            options={POLI_OPTIONS}
                            value={poli}
                            onChange={setPoli}
                        />
                        <AdminlteSelectBs
                            name="poli_rujukan"
                            label="Multi Poli (SelectBs)"
                            options={POLI_OPTIONS}
                            value={multiPoli}
                            onChange={setMultiPoli}
                            multiple
                        />
                        <AdminlteInputDate
                            name="tanggal_periksa"
                            label="Tanggal Periksa"
                            mode="date"
                        />
                        <AdminlteDateRange
                            name="periode"
                            label="Rentang Tanggal"
                            value={dateRange}
                            onChange={setDateRange}
                        />
                        <AdminlteInputColor
                            name="warna_label"
                            label="Warna Label Antrian"
                            value={colorVal}
                            onChange={setColorVal}
                        />
                        <AdminlteInputSlider
                            name="skala_nyeri"
                            label="Skala Progress / Persentase"
                            value={sliderVal}
                            onChange={setSliderVal}
                            postfix="%"
                        />
                        <AdminlteInputSwitch
                            name="status_bpjs"
                            label="Kepesertaan BPJS"
                            checked={bpjsAktif}
                            onChange={setBpjsAktif}
                            onText="Aktif"
                            offText="Nonaktif"
                        />
                        <AdminlteInputFile
                            name="berkas_sep"
                            label="Upload Berkas (InputFile)"
                            accept=".pdf,.jpg,.png"
                        />
                        <div className="md:col-span-2">
                            <AdminlteTextarea
                                name="keluhan"
                                label="Keluhan Utama"
                                rows={2}
                                placeholder="Ringkasan keluhan pasien..."
                            />
                        </div>
                        <div className="md:col-span-2 lg:col-span-3">
                            <AdminlteInputFileKrajee
                                name="lampiran_krajee"
                                label="Dropzone Berkas (InputFileKrajee)"
                                multiple
                                maxSizeKb={2048}
                            />
                        </div>
                        <div className="md:col-span-2 lg:col-span-3">
                            <AdminlteTextEditor
                                name="catatan_klinis"
                                label="Catatan Klinis (TextEditor)"
                                height={120}
                            />
                        </div>
                    </div>
                </AdminlteCard>

                {/* Profile Widget & Progress */}
                <div className="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    <AdminlteProfileWidget
                        name="dr. Andi Wijaya, Sp.PD"
                        desc="Dokter Spesialis Penyakit Dalam"
                        theme="teal"
                    >
                        <div className="grid grid-cols-3 divide-x divide-slate-200 dark:divide-slate-800">
                            <AdminlteProfileColItem title="Pasien" text="42" />
                            <AdminlteProfileColItem title="Resep" text="38" />
                            <AdminlteProfileColItem title="Rating" badge="4.9" theme="success" />
                        </div>
                        <div className="mt-2 border-t border-slate-200 pt-2 dark:border-slate-800">
                            <AdminlteProfileRowItem
                                title="Jadwal Praktik"
                                text="08:00 - 14:00"
                            />
                            <AdminlteProfileRowItem
                                title="Status"
                                badge="Aktif"
                                theme="teal"
                            />
                        </div>
                    </AdminlteProfileWidget>

                    <AdminlteCard
                        title="Progress & Buttons"
                        className="lg:col-span-2"
                    >
                        <div className="space-y-4">
                            <div className="space-y-2">
                                <AdminlteProgress value={75} theme="teal" size="md" withLabel />
                                <AdminlteProgress value={55} theme="info" size="sm" striped />
                                <AdminlteProgress value={90} theme="success" size="sm" animated />
                            </div>
                            <div className="flex flex-wrap gap-2">
                                <AdminlteButton theme="primary" label="Primary" />
                                <AdminlteButton theme="teal" label="Teal" />
                                <AdminlteButton theme="success" label="Success" />
                                <AdminlteButton theme="warning" label="Warning" />
                                <AdminlteButton theme="danger" label="Danger" />
                                <AdminlteButton theme="outline-teal" label="Outline Teal" />
                                <AdminlteButton theme="teal" label="Loading" loading />
                            </div>
                        </div>
                    </AdminlteCard>
                </div>

                {/* DataTable */}
                <AdminlteCard title="DataTable Component" bodyClass="p-4">
                    <AdminlteDataTable
                        id="showcase-table"
                        heads={[
                            { key: 'rm', label: 'No. RM' },
                            { key: 'nama', label: 'Nama Pasien' },
                            { key: 'poli', label: 'Poli' },
                            { key: 'status', label: 'Status' },
                        ]}
                        data={SAMPLE_ROWS}
                        withButtons
                        headTheme="teal"
                    />
                </AdminlteCard>
            </div>

            <AdminlteModal
                open={modalOpen}
                onClose={() => setModalOpen(false)}
                title="Contoh AdminlteModal"
                theme="teal"
                footerSlot={
                    <>
                        <AdminlteButton
                            theme="default"
                            label="Tutup"
                            onClick={() => setModalOpen(false)}
                        />
                        <AdminlteButton
                            theme="teal"
                            label="Oke, Mengerti"
                            onClick={() => setModalOpen(false)}
                        />
                    </>
                }
            >
                <p className="text-slate-600 dark:text-slate-300">
                    Modal ini menggunakan prop familiar AdminLTE (<code>title</code>,{' '}
                    <code>theme</code>, <code>size</code>, <code>footerSlot</code>)
                    dengan aksesibilitas penuh (Escape key & scroll lock).
                </p>
            </AdminlteModal>
        </AppLayout>
    );
}
