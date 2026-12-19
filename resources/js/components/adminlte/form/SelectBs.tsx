import { type AdminlteSelect2Props, Select2 } from './Select2';

export type AdminlteSelectBsProps = AdminlteSelect2Props;

/**
 * Bootstrap-Select equivalent in RILT, powered by the same accessible React Select engine.
 */
export function SelectBs(props: AdminlteSelectBsProps) {
    return <Select2 showTick searchable {...props} />;
}
