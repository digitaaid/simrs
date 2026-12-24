import print from './print'
import exportMethod from './export'
const keuangan = {
    print: Object.assign(print, print),
export: Object.assign(exportMethod, exportMethod),
}

export default keuangan