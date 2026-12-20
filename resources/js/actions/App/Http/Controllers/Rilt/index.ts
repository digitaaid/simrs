import PendaftaranRajalController from './PendaftaranRajalController'
import PendaftaranRajalProsesController from './PendaftaranRajalProsesController'
import KeperawatanRajalController from './KeperawatanRajalController'
import RajalMasterController from './RajalMasterController'
import PemakaianBmhpRajalController from './PemakaianBmhpRajalController'
import PendaftaranRanapController from './PendaftaranRanapController'
import RanapWorkflowController from './RanapWorkflowController'
import Admin from './Admin'
const Rilt = {
    PendaftaranRajalController: Object.assign(PendaftaranRajalController, PendaftaranRajalController),
PendaftaranRajalProsesController: Object.assign(PendaftaranRajalProsesController, PendaftaranRajalProsesController),
KeperawatanRajalController: Object.assign(KeperawatanRajalController, KeperawatanRajalController),
RajalMasterController: Object.assign(RajalMasterController, RajalMasterController),
PemakaianBmhpRajalController: Object.assign(PemakaianBmhpRajalController, PemakaianBmhpRajalController),
PendaftaranRanapController: Object.assign(PendaftaranRanapController, PendaftaranRanapController),
RanapWorkflowController: Object.assign(RanapWorkflowController, RanapWorkflowController),
Admin: Object.assign(Admin, Admin),
}

export default Rilt