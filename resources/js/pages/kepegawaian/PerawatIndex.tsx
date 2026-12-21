import { TenagaMedisManager, TenagaMedisProps } from '@/components/kepegawaian/TenagaMedisManager';

export default function PerawatIndex(props: TenagaMedisProps) {
    return (
        <TenagaMedisManager
            {...props}
            config={{
                title: 'Data Perawat',
                singular: 'Perawat',
                baseUrl: '/rilt/perawat',
            }}
        />
    );
}
