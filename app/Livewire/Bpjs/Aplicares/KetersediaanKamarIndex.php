<?php

namespace App\Livewire\Bpjs\Aplicares;

use App\Http\Controllers\AplicaresController;
use App\Models\Bed;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Livewire\Component;

class KetersediaanKamarIndex extends Component
{
    public $kelas = [], $ruangan = [];
    public function mount()
    {
        $api = new AplicaresController();
        $res  = $api->referensi_kamar();
        if ($res->metadata->code == 1) {
            $this->kelas = $res->response->list;
        } else {
            flash($res->metadata->message, 'danger');
        }
    }
    public function update_bed()
    {
        $kamars = Kamar::get();
        $beds = Bed::get();
        $data = [];
        $tersedia = 0;
        foreach ($kamars as $key => $kamar) {
            $tersedia = $kamar->beds->where('status', 1)->count();
            $data = [
                "kodekelas" =>  $kamar->kodekelas,
                "koderuang" =>  $kamar->koderuang,
                "namaruang" => 'RUANG ' . $kamar->namaruang,
                "kapasitas" => $kamar->kapasitastotal,
                "tersedia" =>    $tersedia,
                "tersediapria" => $kamar->kapasitaspria,
                "tersediawanita" => $kamar->kapasitaswanita,
                "tersediapriawanita" => $kamar->kapasitaspriawanita
            ];
            $request = new Request([
                "data" => $data
            ]);
            $api = new AplicaresController();
            $res  = $api->update_ketersediaan_kamar($request);
            if ($res->metadata->code == 1) {
                flash('Ketersediaan kamar berhasil diupdate', 'success');
            } else {
                dd($res, $data);
                flash($res->metadata->message, 'danger');
            }
        }
    }
    public function render()
    {
        // $api = new AplicaresController();
        // $request = new Request([
        //     "kodekelas" => "KL2",
        //     "koderuang" => "CRM",
        //     "namaruang" => "RUANG CIREMAI",
        //     "kapasitas" => "2",
        //     "tersedia" => "1",
        //     "tersediapria" => "0",
        //     "tersediawanita" => "0",
        //     "tersediapriawanita" => "2"
        // ]);
        // $res  = $api->ruangan_baru($request);
        $api = new AplicaresController();
        $res  = $api->ketersediaan_kamar();
        if ($res->metadata->code == 1) {
            $this->ruangan = $res->response->list;
        } else {
            flash($res->metadata->message, 'danger');
        }
        return view('livewire.bpjs.aplicares.ketersediaan-kamar-index')->title('Ketersediaan Kamar');
    }
}
