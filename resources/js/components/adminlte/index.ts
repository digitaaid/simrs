// Shared theme & helpers
export * from './theme';

// Form components (16 AdminLTE Form equivalents)
export { Button, Button as AdminlteButton, type AdminlteButtonProps } from './form/Button';
export {
    DateRange,
    DateRange as AdminlteDateRange,
    type AdminlteDateRangeProps,
    type DateRangeValue,
} from './form/DateRange';
export { Input, Input as AdminlteInput, type AdminlteInputProps } from './form/Input';
export {
    InputColor,
    InputColor as AdminlteInputColor,
    type AdminlteInputColorProps,
} from './form/InputColor';
export {
    InputDate,
    InputDate as AdminlteInputDate,
    type AdminlteInputDateProps,
} from './form/InputDate';
export {
    InputFile,
    InputFile as AdminlteInputFile,
    type AdminlteInputFileProps,
} from './form/InputFile';
export {
    InputFileKrajee,
    InputFileKrajee as AdminlteInputFileKrajee,
    type AdminlteInputFileKrajeeProps,
} from './form/InputFileKrajee';
export {
    InputGroup,
    InputGroup as AdminlteInputGroup,
    getAdminlteInputClass,
    type InputGroupBaseProps,
} from './form/InputGroup';
export {
    InputSlider,
    InputSlider as AdminlteInputSlider,
    type AdminlteInputSliderProps,
} from './form/InputSlider';
export {
    InputSwitch,
    InputSwitch as AdminlteInputSwitch,
    type AdminlteInputSwitchProps,
} from './form/InputSwitch';
export {
    Options,
    Options as AdminlteOptions,
    normalizeOptions,
    type AdminlteOptionItem,
    type AdminlteOptionsProps,
    type AdminlteOptionsSource,
} from './form/Options';
export { Select, Select as AdminlteSelect, type AdminlteSelectProps } from './form/Select';
export {
    Select2,
    Select2 as AdminlteSelect2,
    type AdminlteSelect2Props,
} from './form/Select2';
export {
    SelectBs,
    SelectBs as AdminlteSelectBs,
    type AdminlteSelectBsProps,
} from './form/SelectBs';
export {
    TextEditor,
    TextEditor as AdminlteTextEditor,
    type AdminlteTextEditorProps,
} from './form/TextEditor';
export {
    Textarea,
    Textarea as AdminlteTextarea,
    type AdminlteTextareaProps,
} from './form/Textarea';

// Widget components (9 AdminLTE Widget equivalents)
export { Alert, Alert as AdminlteAlert, type AdminlteAlertProps } from './widget/Alert';
export {
    Callout,
    Callout as AdminlteCallout,
    type AdminlteCalloutProps,
} from './widget/Callout';
export { Card, Card as AdminlteCard, type AdminlteCardProps } from './widget/Card';
export {
    InfoBox,
    InfoBox as AdminlteInfoBox,
    type AdminlteInfoBoxProps,
} from './widget/InfoBox';
export {
    ProfileColItem,
    ProfileColItem as AdminlteProfileColItem,
    type AdminlteProfileColItemProps,
} from './widget/ProfileColItem';
export {
    ProfileRowItem,
    ProfileRowItem as AdminlteProfileRowItem,
    type AdminlteProfileRowItemProps,
} from './widget/ProfileRowItem';
export {
    ProfileWidget,
    ProfileWidget as AdminlteProfileWidget,
    type AdminlteProfileWidgetProps,
} from './widget/ProfileWidget';
export {
    Progress,
    Progress as AdminlteProgress,
    type AdminlteProgressProps,
} from './widget/Progress';
export {
    SmallBox,
    SmallBox as AdminlteSmallBox,
    type AdminlteSmallBoxProps,
} from './widget/SmallBox';

// Tool components (2 AdminLTE Tool equivalents)
export {
    DataTable,
    DataTable as AdminlteDataTable,
    type AdminlteDataTableHead,
    type AdminlteDataTableProps,
} from './tool/DataTable';
export { Modal, Modal as AdminlteModal, type AdminlteModalProps } from './tool/Modal';

// Layout components (2 AdminLTE Layout equivalents)
export {
    NavbarDarkmodeWidget,
    NavbarDarkmodeWidget as AdminlteNavbarDarkmodeWidget,
    type AdminlteNavbarDarkmodeWidgetProps,
} from './layout/NavbarDarkmodeWidget';
export {
    NavbarNotification,
    NavbarNotification as AdminlteNavbarNotification,
    type AdminlteNavbarNotificationProps,
    type NavbarNotificationItem,
} from './layout/NavbarNotification';
