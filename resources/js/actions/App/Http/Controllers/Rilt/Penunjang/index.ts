import HasilPenunjangRiltController from './HasilPenunjangRiltController'
import FileUploadPasienRiltController from './FileUploadPasienRiltController'
import KemoterapiRiltController from './KemoterapiRiltController'
const Penunjang = {
    HasilPenunjangRiltController: Object.assign(HasilPenunjangRiltController, HasilPenunjangRiltController),
FileUploadPasienRiltController: Object.assign(FileUploadPasienRiltController, FileUploadPasienRiltController),
KemoterapiRiltController: Object.assign(KemoterapiRiltController, KemoterapiRiltController),
}

export default Penunjang