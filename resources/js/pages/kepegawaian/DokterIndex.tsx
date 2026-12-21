import { TenagaMedisManager, TenagaMedisProps } from '@/components/kepegawaian/TenagaMedisManager';

export default function DokterIndex(props: TenagaMedisProps) {
    return (
        <TenagaMedisManager
            {...props}
            config={{
                title: 'Data Dokter',
                singular: 'Dokter',
                baseUrl: '/rilt/dokter',
                hasKodeJkn: true,
                licenseField: 'sip',
                licenseLabel: 'SIP',
                supportsExcel: true,
            }}
        />
    );
}
