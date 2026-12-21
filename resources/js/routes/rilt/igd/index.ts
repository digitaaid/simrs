import pendaftaran from './pendaftaran'
import keperawatan from './keperawatan'
import bmhp from './bmhp'
import pemeriksaan from './pemeriksaan'
const igd = {
    pendaftaran: Object.assign(pendaftaran, pendaftaran),
keperawatan: Object.assign(keperawatan, keperawatan),
bmhp: Object.assign(bmhp, bmhp),
pemeriksaan: Object.assign(pemeriksaan, pemeriksaan),
}

export default igd