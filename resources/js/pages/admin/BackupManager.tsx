import { Head, router } from '@inertiajs/react';
import { useState } from 'react';
import { ConfirmDialog } from '@/components/ui/ConfirmDialog';
import { PageCard } from '@/components/ui/PageCard';
import {
    riltButtonDangerClass,
    riltButtonPrimaryClass,
    riltButtonSecondaryClass,
} from '@/components/ui/FormField';
import AppLayout from '@/layouts/AppLayout';

type BackupFile = {
    path: string;
    name: string;
    size_bytes: number;
    size_human: string;
    last_modified: string;
    timestamp: number;
};

type Props = {
    files: BackupFile[];
    diskName: string;
    backupFolder: string;
    totalCount: number;
    totalSizeHuman: string;
    latestBackupAt: string | null;
};

export default function BackupManager({
    files,
    diskName,
    backupFolder,
    totalCount,
    totalSizeHuman,
    latestBackupAt,
}: Props) {
    const [busyAction, setBusyAction] = useState<string | null>(null);
    const [confirmState, setConfirmState] = useState<{
        title: string;
        message: string;
        confirmLabel: string;
        onConfirm: () => void;
    } | null>(null);

    const runBackup = (onlyDb: boolean) => {
        const key = onlyDb ? 'db' : 'full';
        router.post(
            '/rilt/backup-sistem/run',
            { only_db: onlyDb },
            {
                preserveScroll: true,
                onStart: () => setBusyAction(key),
                onFinish: () => setBusyAction(null),
            },
        );
    };

    const runCleanup = () => {
        setConfirmState({
            title: 'Bersihkan Backup Lama',
            message: 'Jalankan pembersihan backup lama sesuai aturan retensi?',
            confirmLabel: 'Ya, Bersihkan',
            onConfirm: () => {
                router.post(
                    '/rilt/backup-sistem/cleanup',
                    {},
                    {
                        preserveScroll: true,
                        onStart: () => setBusyAction('cleanup'),
                        onFinish: () => {
                            setBusyAction(null);
                            setConfirmState(null);
                        },
                    },
                );
            },
        });
    };

    const deleteBackup = (file: BackupFile) => {
        setConfirmState({
            title: 'Hapus File Backup',
            message: `Hapus file backup "${file.name}"?`,
            confirmLabel: 'Ya, Hapus',
            onConfirm: () => {
                router.delete('/rilt/backup-sistem', {
                    data: { path: file.path },
                    preserveScroll: true,
                    onStart: () => setBusyAction(file.path),
                    onFinish: () => {
                        setBusyAction(null);
                        setConfirmState(null);
                    },
                });
            },
        });
    };

    return (
        <AppLayout
            title="Backup Sistem"
            subtitle="Manajemen arsip backup database dan berkas aplikasi"
            breadcrumbs={[
                { label: 'RILT', href: '/rilt' },
                { label: 'Pengaturan' },
                { label: 'Backup Sistem' },
            ]}
        >
            <Head title="Backup Sistem" />

            <div className="mb-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-sky-700 dark:text-sky-400">
                        {totalCount.toLocaleString('id-ID')}
                    </div>
                    <div className="mt-1 text-xs text-slate-500">Total Arsip Backup</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold text-teal-700 dark:text-teal-400">{totalSizeHuman}</div>
                    <div className="mt-1 text-xs text-slate-500">Total Ukuran Backup</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-lg font-bold text-emerald-700 dark:text-emerald-400">
                        {latestBackupAt ?? 'Belum Ada'}
                    </div>
                    <div className="mt-1 text-xs text-slate-500">Backup Terakhir</div>
                </div>
                <div className="rounded-xl border border-slate-200 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                    <div className="text-2xl font-bold uppercase text-slate-700 dark:text-slate-200">
                        {diskName}
                    </div>
                    <div className="mt-1 text-xs text-slate-500">Disk Penyimpanan</div>
                </div>
            </div>

            <PageCard
                title="Manajemen Backup Sistem"
                subtitle={`Folder target: ${diskName}://${backupFolder}`}
                actions={
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            disabled={busyAction !== null}
                            onClick={() => runBackup(true)}
                            className={riltButtonPrimaryClass}
                        >
                            {busyAction === 'db' ? 'Memproses…' : 'Backup Database'}
                        </button>
                        <button
                            type="button"
                            disabled={busyAction !== null}
                            onClick={() => runBackup(false)}
                            className={riltButtonSecondaryClass}
                        >
                            {busyAction === 'full' ? 'Memproses…' : 'Backup Lengkap'}
                        </button>
                        <button
                            type="button"
                            disabled={busyAction !== null}
                            onClick={runCleanup}
                            className={riltButtonSecondaryClass}
                        >
                            {busyAction === 'cleanup' ? 'Membersihkan…' : 'Bersihkan Lama'}
                        </button>
                    </div>
                }
            >
                <div className="mb-3 text-xs text-slate-500">
                    Jadwal otomatis: <code className="rounded bg-slate-100 px-1.5 py-0.5 dark:bg-slate-800">backup:clean</code> (01:00) &amp;{' '}
                    <code className="rounded bg-slate-100 px-1.5 py-0.5 dark:bg-slate-800">backup:run --only-db</code> (02:00)
                </div>

                <div className="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table className="w-full min-w-[700px] text-left text-xs">
                        <thead className="bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <tr>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">No</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Nama File Backup</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-right font-semibold dark:border-slate-700">Ukuran</th>
                                <th className="border-b border-slate-200 px-3 py-2 font-semibold dark:border-slate-700">Waktu Dibuat</th>
                                <th className="border-b border-slate-200 px-3 py-2 text-center font-semibold dark:border-slate-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {files.map((file, idx) => (
                                <tr key={file.path} className="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td className="border-b border-slate-100 px-3 py-2 dark:border-slate-800">{idx + 1}</td>
                                    <td className="border-b border-slate-100 px-3 py-2 font-semibold text-slate-800 dark:border-slate-800 dark:text-slate-100">
                                        {file.name}
                                    </td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-right dark:border-slate-800">
                                        {file.size_human}
                                    </td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                                        {file.last_modified}
                                    </td>
                                    <td className="whitespace-nowrap border-b border-slate-100 px-3 py-2 text-center dark:border-slate-800">
                                        <div className="inline-flex gap-2">
                                            <a
                                                href={`/rilt/backup-sistem/download?path=${encodeURIComponent(file.path)}`}
                                                className={riltButtonSecondaryClass}
                                            >
                                                Unduh
                                            </a>
                                            <button
                                                type="button"
                                                disabled={busyAction === file.path}
                                                onClick={() => deleteBackup(file)}
                                                className={riltButtonDangerClass}
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {files.length === 0 && (
                                <tr>
                                    <td colSpan={5} className="p-8 text-center text-slate-500">
                                        Belum ada arsip backup pada disk {diskName}.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </PageCard>

            <ConfirmDialog
                open={Boolean(confirmState)}
                onClose={() => setConfirmState(null)}
                onConfirm={() => confirmState?.onConfirm()}
                title={confirmState?.title ?? 'Konfirmasi'}
                message={confirmState?.message ?? ''}
                confirmLabel={confirmState?.confirmLabel}
                loading={Boolean(busyAction)}
            />
        </AppLayout>
    );
}
