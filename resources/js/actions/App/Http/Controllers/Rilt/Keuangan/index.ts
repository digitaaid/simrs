import KasirRiltController from './KasirRiltController'
import KeuanganRiltController from './KeuanganRiltController'
import AkuntansiRiltController from './AkuntansiRiltController'
import HutangSupplierController from './HutangSupplierController'
import MasterKeuanganRiltController from './MasterKeuanganRiltController'
const Keuangan = {
    KasirRiltController: Object.assign(KasirRiltController, KasirRiltController),
KeuanganRiltController: Object.assign(KeuanganRiltController, KeuanganRiltController),
AkuntansiRiltController: Object.assign(AkuntansiRiltController, AkuntansiRiltController),
HutangSupplierController: Object.assign(HutangSupplierController, HutangSupplierController),
MasterKeuanganRiltController: Object.assign(MasterKeuanganRiltController, MasterKeuanganRiltController),
}

export default Keuangan