import { TenagaMedisManager, TenagaMedisProps } from '@/components/kepegawaian/TenagaMedisManager';

export default function ApotekerIndex(props: TenagaMedisProps) {
    return (
        <TenagaMedisManager
            {...props}
            config={{
                title: 'Data Apoteker',
                singular: 'Apoteker',
                baseUrl: '/apoteker',
                licenseField: 'sipa',
                licenseLabel: 'SIPA',
            }}
        />
    );
}
