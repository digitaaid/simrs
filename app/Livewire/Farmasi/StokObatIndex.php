<?php

namespace App\Livewire\Farmasi;

use App\Models\Obat;
use App\Models\ResepFarmasiDetail;
use App\Models\StokObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class StokObatIndex extends Component
{
    public $obat;
    public $id, $kode, $obat_id, $nama_obat, $harga_beli, $konversi_satuan;
    public $diskon_beli = 0, $pajak_ppn = 11, $jumlah_satuan = 0, $jumlah_kemasan = 0, $tgl_input, $tgl_expire;
    public $form = 0, $formedit = 0;
    public function store(Request $request)
    {
        if ($this->id) {
            $stok = StokObat::find($this->id);
            $obat = Obat::find($stok->obat_id);
            $stok->jumlah_kemasan = round($this->jumlah_satuan / $obat->konversi_satuan);
            $stok->jumlah_satuan = $this->jumlah_satuan;
            $stok->harga_beli = $this->harga_beli;
            // $stok->pajak_ppn = $this->pajak_ppn;
            $stok->diskon_beli = $this->diskon_beli;
            $stok->tgl_input = $this->tgl_input;
            $stok->tgl_expire = $this->tgl_expire;
            $stok->user = Auth::user()->id;
            $stok->pic =  Auth::user()->name;
            $hargasatuan = $this->harga_beli / $obat->konversi_satuan;
            $hargatotal = $hargasatuan * $this->jumlah_satuan;
            $hargapppn = $hargatotal + ($hargatotal * 11 / 100);
            $hargadiskon = $hargapppn - ($hargatotal * $this->diskon_beli / 100);
            $stok->total_harga = round($hargadiskon);
            $stok->update();
        } else {
            $now = now()->timestamp;
            $obat = Obat::find($this->obat_id);
            $request['kode'] = 'SO' . $now;
            $request['obat_id'] = $obat->id;
            $request['nama'] = $obat->nama;
            $request['harga_beli'] = $this->harga_beli;
            $request['pajak_ppn'] = $this->pajak_ppn;
            $request['diskon_beli'] = $this->diskon_beli;
            $request['tgl_input'] = $this->tgl_input;
            $request['tgl_expire'] = $this->tgl_expire;
            $request['user'] = Auth::user()->id;
            $request['pic'] = Auth::user()->name;
            $request['jumlah_kemasan'] = round($this->jumlah_satuan / $obat->konversi_satuan);
            $request['jumlah_satuan'] = $this->jumlah_satuan;
            $hargasatuan = $this->harga_beli / $obat->konversi_satuan;
            $hargatotal = $hargasatuan * $request->jumlah_satuan;
            $hargapppn = $hargatotal + ($hargatotal * 11 / 100);
            $hargadiskon = $hargapppn - ($hargatotal * $this->diskon_beli / 100);
            $request['total_harga'] = round($hargadiskon);
            $stok = StokObat::create($request->all());
        }
        Alert::success('Success', 'Berhasil Input Stok');
        $url = route('stokobat.index') . "?kode=" . $obat->id;
        return redirect()->to($url);
    }
    public function tambah()
    {
        $this->form = $this->form ? 0 : 1;
        $this->tgl_input = now()->format('Y-m-d');
    }
    public function edit($id)
    {
        $this->form = 1;
        $stok = StokObat::find($id);
        $this->kode = $stok->kode;
        $this->id = $stok->id;
        $this->harga_beli = $stok->harga_beli;
        $this->diskon_beli = $stok->diskon_beli;
        $this->jumlah_kemasan = $stok->jumlah_kemasan;
        $this->jumlah_satuan = $stok->jumlah_satuan;
        $this->tgl_input = $stok->tgl_input;
        $this->tgl_expire = $stok->tgl_expire;
    }
    public function hapus($id)
    {
        $stok = StokObat::find($id);
        $obat = Obat::find($stok->obat_id);
        $stok->delete();
        Alert::success('Success', 'Berhasil hapus catatan Input Stok');
        $url = route('stokobat.index') . "?kode=" . $obat->id;
        return redirect()->to($url);
    }
    public function mount(Request $request)
    {
        $this->obat = Obat::withSum('stoks', 'jumlah_satuan')
            ->withSum('reseps', 'jumlah')
            ->findOrFail($request->kode);
        $this->obat_id = $this->obat->id;
        $this->nama_obat = $this->obat->nama;
        $this->harga_beli = $this->obat->harga_beli;
        $this->konversi_satuan = $this->obat->konversi_satuan;
    }
    public function render()
    {
        $stoks = StokObat::where('obat_id', $this->obat_id)->get();
        $resepfarmasidetails = ResepFarmasiDetail::with(['resep'])
            ->where('obat_id', $this->obat_id)
            ->latest()
            ->limit(500)
            ->get();
        $totalPemakaianJumlah = (int) ResepFarmasiDetail::where('obat_id', $this->obat_id)->sum('jumlah');
        $totalPemakaianSubtotal = (float) ResepFarmasiDetail::where('obat_id', $this->obat_id)->sum('subtotal');

        return view('livewire.farmasi.stok-obat-index', compact(
            'stoks',
            'resepfarmasidetails',
            'totalPemakaianJumlah',
            'totalPemakaianSubtotal'
        ))->title('Stok Obat ' . $this->obat->nama);
    }
}
