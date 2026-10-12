<div>
    <x-adminlte-card theme="primary" title="Triage Scale IGD" icon="fas fa-ambulance">
        <div class="row">
            <div class="col-md-12">
                <x-adminlte-textarea igroup-size="sm" rows=4 label="Keluhan Utama" name="keluhan_utama"
                    wire:model="keluhan_utama" />
            </div>
            <div class="col-md-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center bg-dark">#</th>
                            <th class="text-center bg-danger">Level 1</th>
                            <th class="text-center bg-orange ">Level 2</th>
                            <th class="text-center bg-warning">Level 3</th>
                            <th class="text-center bg-success">Level 4</th>
                            <th class="text-center bg-secondary">Level 5</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>A</td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level1_stridor"
                                            name="level1_stridor" value="1">
                                        <label for="level1_stridor" class="custom-control-label">
                                            Stridor</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level1_gurgling"
                                            name="level1_gurgling" value="1">
                                        <label for="level1_gurgling" class="custom-control-label">Gurgling</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level1_snoring"
                                            name="level1_snoring" value="1">
                                        <label for="level1_snoring" class="custom-control-label">Snoring</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level1_gagging"
                                            name="level1_gagging" value="1">
                                        <label for="level1_gagging" class="custom-control-label">Gagging</label>
                                    </div>
                                </div>
                                <b>RESUSITASI SEGERA</b>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level2_airway_paten"
                                            name="level2_airway_paten" value="1">
                                        <label for="level2_airway_paten" class="custom-control-label">
                                            Airway Paten</label>
                                    </div>
                                </div>
                                <b>GAWAT DARURAT</b>
                                <br>
                                <b>(10 MENIT)</b>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level3_airway_paten"
                                            name="level3_airway_paten" value="1">
                                        <label for="level3_airway_paten" class="custom-control-label">
                                            Airway Paten</label>
                                    </div>

                                </div>
                                <b>URGENT/GAWAT TIDAK DARURAT</b>
                                <br>
                                <b>(30 MENIT)</b>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level4_airway_paten"
                                            name="level4_airway_paten" value="1">
                                        <label for="level4_airway_paten" class="custom-control-label">
                                            Airway Paten</label>
                                    </div>

                                </div>
                                <b>SEMI DARURAT</b>
                                <br>
                                <b>(60 MENIT)</b>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="level5_airway_paten"
                                            name="level5_airway_paten" value="1">
                                        <label for="level5_airway_paten" class="custom-control-label">
                                            Airway Paten</label>
                                    </div>

                                </div>
                                <b>TIDAK DARURAT</b>
                                <br>
                                <b>(120 MENIT)</b>
                            </td>
                        </tr>
                        <tr>
                            <td>B</td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" id="category_b_level1_apneu"
                                            name="category_b_level1_apneu" value="1">
                                        <label for="category_b_level1_apneu" class="custom-control-label">Apneu</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level1_bradipneu" name="category_b_level1_bradipneu"
                                            value="1">
                                        <label for="category_b_level1_bradipneu" class="custom-control-label">
                                            Bradipneu (&lt;10x/menit)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level1_sianosis_central"
                                            name="category_b_level1_sianosis_central" value="1">
                                        <label for="category_b_level1_sianosis_central" class="custom-control-label">
                                            Sianosis central</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level1_spo2_below_80"
                                            name="category_b_level1_spo2_below_80" value="1">
                                        <label for="category_b_level1_spo2_below_80" class="custom-control-label">
                                            SpO2 &lt;80%</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level1_takipneu" name="category_b_level1_takipneu"
                                            value="1">
                                        <label for="category_b_level1_takipneu" class="custom-control-label">
                                            Takipneu (RR &gt;30x/menit)</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level2_takipneu" name="category_b_level2_takipneu"
                                            value="1">
                                        <label for="category_b_level2_takipneu" class="custom-control-label">
                                            Takipneu (RR &gt;30x/menit)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level2_sianosis_perifer"
                                            name="category_b_level2_sianosis_perifer" value="1">
                                        <label for="category_b_level2_sianosis_perifer" class="custom-control-label">
                                            Sianosis perifer</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level2_dispneu" name="category_b_level2_dispneu"
                                            value="1">
                                        <label for="category_b_level2_dispneu"
                                            class="custom-control-label">Dispneu</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level2_spo2_80_90" name="category_b_level2_spo2_80_90"
                                            value="1">
                                        <label for="category_b_level2_spo2_80_90" class="custom-control-label">
                                            SpO2 80-90%</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level3_sesak_nafas" name="category_b_level3_sesak_nafas"
                                            value="1">
                                        <label for="category_b_level3_sesak_nafas" class="custom-control-label">
                                            Sesak nafas</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level3_rr_20_30" name="category_b_level3_rr_20_30"
                                            value="1">
                                        <label for="category_b_level3_rr_20_30" class="custom-control-label">
                                            RR 20-30 x/i</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level3_spo2_90_95" name="category_b_level3_spo2_90_95"
                                            value="1">
                                        <label for="category_b_level3_spo2_90_95" class="custom-control-label">
                                            SpO2 90-95%</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level4_pola_nafas_normal"
                                            name="category_b_level4_pola_nafas_normal" value="1">
                                        <label for="category_b_level4_pola_nafas_normal" class="custom-control-label">
                                            Pola napas normal</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level4_rr_16_20" name="category_b_level4_rr_16_20"
                                            value="1">
                                        <label for="category_b_level4_rr_16_20" class="custom-control-label">
                                            RR 16-20 x/i</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level4_spo2_99" name="category_b_level4_spo2_99"
                                            value="1">
                                        <label for="category_b_level4_spo2_99" class="custom-control-label">
                                            SpO2 99%</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level5_pola_nafas_normal"
                                            name="category_b_level5_pola_nafas_normal" value="1">
                                        <label for="category_b_level5_pola_nafas_normal" class="custom-control-label">
                                            Pola napas normal</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level5_rr_16_20" name="category_b_level5_rr_16_20"
                                            value="1">
                                        <label for="category_b_level5_rr_16_20" class="custom-control-label">
                                            RR 16-20 x/i</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_b_level5_spo2_99" name="category_b_level5_spo2_99"
                                            value="1">
                                        <label for="category_b_level5_spo2_99" class="custom-control-label">
                                            SpO2 99%</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>C</td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_henti_jantung"
                                            name="category_c_level1_henti_jantung" value="1">
                                        <label for="category_c_level1_henti_jantung"
                                            class="custom-control-label">Heart Arrest</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_perdarahan_berat_hemodinamik"
                                            name="category_c_level1_perdarahan_berat_hemodinamik" value="1">
                                        <label for="category_c_level1_perdarahan_berat_hemodinamik"
                                            class="custom-control-label">
                                            Perdarahan berat dengan gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_hipotensi" name="category_c_level1_hipotensi"
                                            value="1">
                                        <label for="category_c_level1_hipotensi" class="custom-control-label">
                                            Hipotensi (sistol &lt;80) dengan gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_hr_below_60" name="category_c_level1_hr_below_60"
                                            value="1">
                                        <label for="category_c_level1_hr_below_60" class="custom-control-label">
                                            Heart rate &lt;60 (dewasa) dengan gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_hr_above_120" name="category_c_level1_hr_above_120"
                                            value="1">
                                        <label for="category_c_level1_hr_above_120" class="custom-control-label">
                                            Heart rate &gt;120 (dewasa) dengan gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_hr_above_200" name="category_c_level1_hr_above_200"
                                            value="1">
                                        <label for="category_c_level1_hr_above_200" class="custom-control-label">
                                            Heart rate &gt;200 (anak) dengan gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level1_crt_above_2" name="category_c_level1_crt_above_2"
                                            value="1">
                                        <label for="category_c_level1_crt_above_2" class="custom-control-label">CRT
                                            &gt;2&quot;</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_hr_below_60" name="category_c_level2_hr_below_60"
                                            value="1">
                                        <label for="category_c_level2_hr_below_60" class="custom-control-label">
                                            Heart rate &lt;60 (dewasa) tanpa gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_hr_above_150" name="category_c_level2_hr_above_150"
                                            value="1">
                                        <label for="category_c_level2_hr_above_150" class="custom-control-label">
                                            Heart rate &gt;150 tanpa gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_akral_dingin" name="category_c_level2_akral_dingin"
                                            value="1">
                                        <label for="category_c_level2_akral_dingin" class="custom-control-label">Akral
                                            dingin</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_td_above_180" name="category_c_level2_td_above_180"
                                            value="1">
                                        <label for="category_c_level2_td_above_180" class="custom-control-label">
                                            TD sistol &gt;180 dengan kerusakan organ target</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_td_hamil" name="category_c_level2_td_hamil"
                                            value="1">
                                        <label for="category_c_level2_td_hamil" class="custom-control-label">
                                            TD sistol &gt;160 pada wanita hamil dengan tanda impending eklamsi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_perdarahan_berat"
                                            name="category_c_level2_perdarahan_berat" value="1">
                                        <label for="category_c_level2_perdarahan_berat" class="custom-control-label">
                                            Perdarahan berat tanpa gangguan hemodinamik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level2_crt_above_2" name="category_c_level2_crt_above_2"
                                            value="1">
                                        <label for="category_c_level2_crt_above_2" class="custom-control-label">CRT
                                            &gt;2&quot;</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level3_perdarahan_sedang"
                                            name="category_c_level3_perdarahan_sedang" value="1">
                                        <label for="category_c_level3_perdarahan_sedang"
                                            class="custom-control-label">Perdarahan sedang</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level3_td_hamil" name="category_c_level3_td_hamil"
                                            value="1">
                                        <label for="category_c_level3_td_hamil" class="custom-control-label">
                                            TD sistol &gt;160 pada wanita hamil tanpa tanda impending eklamsi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level3_crt_below_2" name="category_c_level3_crt_below_2"
                                            value="1">
                                        <label for="category_c_level3_crt_below_2" class="custom-control-label">CRT
                                            &lt;2&quot;</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level4_perdarahan_ringan"
                                            name="category_c_level4_perdarahan_ringan" value="1">
                                        <label for="category_c_level4_perdarahan_ringan"
                                            class="custom-control-label">Perdarahan ringan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level4_crt_below_2" name="category_c_level4_crt_below_2"
                                            value="1">
                                        <label for="category_c_level4_crt_below_2" class="custom-control-label">CRT
                                            &lt;2&quot;</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level4_tanpa_gangguan_hemodinamik"
                                            name="category_c_level4_tanpa_gangguan_hemodinamik" value="1">
                                        <label for="category_c_level4_tanpa_gangguan_hemodinamik"
                                            class="custom-control-label">
                                            Tidak ada gangguan hemodinamik</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level5_perdarahan_ringan"
                                            name="category_c_level5_perdarahan_ringan" value="1">
                                        <label for="category_c_level5_perdarahan_ringan"
                                            class="custom-control-label">Perdarahan ringan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_c_level5_tanpa_gangguan_hemodinamik"
                                            name="category_c_level5_tanpa_gangguan_hemodinamik" value="1">
                                        <label for="category_c_level5_tanpa_gangguan_hemodinamik"
                                            class="custom-control-label">
                                            Tidak ada gangguan hemodinamik</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>D</td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level1_koma" name="category_d_level1_koma" value="1">
                                        <label for="category_d_level1_koma" class="custom-control-label">Koma</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level1_sopor" name="category_d_level1_sopor"
                                            value="1">
                                        <label for="category_d_level1_sopor"
                                            class="custom-control-label">Sopor</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level1_letargis" name="category_d_level1_letargis"
                                            value="1">
                                        <label for="category_d_level1_letargis"
                                            class="custom-control-label">Letargis</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level1_gcs_below_9" name="category_d_level1_gcs_below_9"
                                            value="1">
                                        <label for="category_d_level1_gcs_below_9" class="custom-control-label">GCS
                                            &lt;9</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level2_letargis" name="category_d_level2_letargis"
                                            value="1">
                                        <label for="category_d_level2_letargis"
                                            class="custom-control-label">Letargis</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level2_somnolen" name="category_d_level2_somnolen"
                                            value="1">
                                        <label for="category_d_level2_somnolen"
                                            class="custom-control-label">Somnolen</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level2_gcs_9_12" name="category_d_level2_gcs_9_12"
                                            value="1">
                                        <label for="category_d_level2_gcs_9_12" class="custom-control-label">GCS
                                            9-12</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level3_somnolen" name="category_d_level3_somnolen"
                                            value="1">
                                        <label for="category_d_level3_somnolen"
                                            class="custom-control-label">Somnolen</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level3_komposmentis" name="category_d_level3_komposmentis"
                                            value="1">
                                        <label for="category_d_level3_komposmentis"
                                            class="custom-control-label">Komposmentis</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level3_gcs_13_15" name="category_d_level3_gcs_13_15"
                                            value="1">
                                        <label for="category_d_level3_gcs_13_15" class="custom-control-label">GCS
                                            13-15</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level4_komposmentis" name="category_d_level4_komposmentis"
                                            value="1">
                                        <label for="category_d_level4_komposmentis"
                                            class="custom-control-label">Komposmentis</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level4_gcs_15" name="category_d_level4_gcs_15"
                                            value="1">
                                        <label for="category_d_level4_gcs_15" class="custom-control-label">GCS
                                            15</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level5_komposmentis" name="category_d_level5_komposmentis"
                                            value="1">
                                        <label for="category_d_level5_komposmentis"
                                            class="custom-control-label">Komposmentis</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_d_level5_gcs_15" name="category_d_level5_gcs_15"
                                            value="1">
                                        <label for="category_d_level5_gcs_15" class="custom-control-label">GCS
                                            15</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>E</td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_kejang" name="category_e_level1_kejang"
                                            value="1">
                                        <label for="category_e_level1_kejang"
                                            class="custom-control-label">Kejang</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_nyeri_dada_ska"
                                            name="category_e_level1_nyeri_dada_ska" value="1">
                                        <label for="category_e_level1_nyeri_dada_ska"
                                            class="custom-control-label">Nyeri dada khas SKA</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_combustio_dewasa"
                                            name="category_e_level1_combustio_dewasa" value="1">
                                        <label for="category_e_level1_combustio_dewasa" class="custom-control-label">
                                            Combustio derajat II &gt;25% atau derajat III &gt;10% pada dewasa</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_combustio_anak"
                                            name="category_e_level1_combustio_anak" value="1">
                                        <label for="category_e_level1_combustio_anak" class="custom-control-label">
                                            Combustio derajat II &gt;20% pada anak</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_cedera_kepala_berat"
                                            name="category_e_level1_cedera_kepala_berat" value="1">
                                        <label for="category_e_level1_cedera_kepala_berat"
                                            class="custom-control-label">Cedera Kepala Berat</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_intoksikasi" name="category_e_level1_intoksikasi"
                                            value="1">
                                        <label for="category_e_level1_intoksikasi" class="custom-control-label">
                                            Intoksikasi dengan penurunan kesadaran</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_gds_below_60" name="category_e_level1_gds_below_60"
                                            value="1">
                                        <label for="category_e_level1_gds_below_60" class="custom-control-label">GDS
                                            &lt;60</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_dehidrasi_berat"
                                            name="category_e_level1_dehidrasi_berat" value="1">
                                        <label for="category_e_level1_dehidrasi_berat" class="custom-control-label">
                                            Muntah atau diare dengan dehidrasi berat</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level1_gawat_janin" name="category_e_level1_gawat_janin"
                                            value="1">
                                        <label for="category_e_level1_gawat_janin" class="custom-control-label">Gawat
                                            janin</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_nyeri_berat" name="category_e_level2_nyeri_berat"
                                            value="1">
                                        <label for="category_e_level2_nyeri_berat" class="custom-control-label">Nyeri
                                            berat, skor 7-10</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_combustio_wajah"
                                            name="category_e_level2_combustio_wajah" value="1">
                                        <label for="category_e_level2_combustio_wajah" class="custom-control-label">
                                            Combustio pada wajah yang berpotensi edema laring</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_combustio_sedang"
                                            name="category_e_level2_combustio_sedang" value="1">
                                        <label for="category_e_level2_combustio_sedang" class="custom-control-label">
                                            Combustio derajat II 20-25% dewasa, 10-20% anak</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_nyeri_dada_tidak_khas"
                                            name="category_e_level2_nyeri_dada_tidak_khas" value="1">
                                        <label for="category_e_level2_nyeri_dada_tidak_khas"
                                            class="custom-control-label">
                                            Nyeri dada tidak khas SKA</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_demam_letargi"
                                            name="category_e_level2_demam_letargi" value="1">
                                        <label for="category_e_level2_demam_letargi"
                                            class="custom-control-label">Demam dengan letargi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_dehidrasi_sedang"
                                            name="category_e_level2_dehidrasi_sedang" value="1">
                                        <label for="category_e_level2_dehidrasi_sedang" class="custom-control-label">
                                            Muntah atau diare dengan dehidrasi sedang</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_cedera_kimia" name="category_e_level2_cedera_kimia"
                                            value="1">
                                        <label for="category_e_level2_cedera_kimia"
                                            class="custom-control-label">Cedera kimia</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_cedera_fisik_mata_dalam"
                                            name="category_e_level2_cedera_fisik_mata_dalam" value="1">
                                        <label for="category_e_level2_cedera_fisik_mata_dalam"
                                            class="custom-control-label">
                                            Cedera fisik mata (dalam)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_cedera_kepala_sedang"
                                            name="category_e_level2_cedera_kepala_sedang" value="1">
                                        <label for="category_e_level2_cedera_kepala_sedang"
                                            class="custom-control-label">
                                            Cedera kepala sedang</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_trauma_multipel"
                                            name="category_e_level2_trauma_multipel" value="1">
                                        <label for="category_e_level2_trauma_multipel"
                                            class="custom-control-label">Trauma multipel</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_trauma_lokal_berat"
                                            name="category_e_level2_trauma_lokal_berat" value="1">
                                        <label for="category_e_level2_trauma_lokal_berat"
                                            class="custom-control-label">
                                            Trauma lokal berat (fraktur pelvis) / amputasi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_hemoperesis_akut"
                                            name="category_e_level2_hemoperesis_akut" value="1">
                                        <label for="category_e_level2_hemoperesis_akut"
                                            class="custom-control-label">Hemoperesis akut</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_retensio_urin"
                                            name="category_e_level2_retensio_urin" value="1">
                                        <label for="category_e_level2_retensio_urin"
                                            class="custom-control-label">Retensio urin</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_ketuban_pecah_dini"
                                            name="category_e_level2_ketuban_pecah_dini" value="1">
                                        <label for="category_e_level2_ketuban_pecah_dini"
                                            class="custom-control-label">Ketuban pecah dini</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_intoksikasi_tanpa_penurunan_kesadaran"
                                            name="category_e_level2_intoksikasi_tanpa_penurunan_kesadaran"
                                            value="1">
                                        <label for="category_e_level2_intoksikasi_tanpa_penurunan_kesadaran"
                                            class="custom-control-label">
                                            Intoksikasi tanpa penurunan kesadaran</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_gigitan_hewan_berbisa"
                                            name="category_e_level2_gigitan_hewan_berbisa" value="1">
                                        <label for="category_e_level2_gigitan_hewan_berbisa"
                                            class="custom-control-label">
                                            Digigit ular dan hewan berbisa lain</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level2_dehidrasi_gangguan_kejiwaan"
                                            name="category_e_level2_dehidrasi_gangguan_kejiwaan" value="1">
                                        <label for="category_e_level2_dehidrasi_gangguan_kejiwaan"
                                            class="custom-control-label">
                                            Gagal pulih dan dehidrasi sedang pada pasien gangguan kejiwaan</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_combustio_ringan"
                                            name="category_e_level3_combustio_ringan" value="1">
                                        <label for="category_e_level3_combustio_ringan" class="custom-control-label">
                                            Combustio derajat II &lt;15% dewasa, &lt;1% anak</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_cedera_mata" name="category_e_level3_cedera_mata"
                                            value="1">
                                        <label for="category_e_level3_cedera_mata" class="custom-control-label">
                                            Cedera fisik mata (superfisial)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_cedera_kepala_ringan"
                                            name="category_e_level3_cedera_kepala_ringan" value="1">
                                        <label for="category_e_level3_cedera_kepala_ringan"
                                            class="custom-control-label">
                                            Cedera kepala ringan dengan riwayat penurunan kesadaran</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_dehidrasi_ringan"
                                            name="category_e_level3_dehidrasi_ringan" value="1">
                                        <label for="category_e_level3_dehidrasi_ringan" class="custom-control-label">
                                            Muntah atau diare dengan dehidrasi ringan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_nyeri_dada_gerd"
                                            name="category_e_level3_nyeri_dada_gerd" value="1">
                                        <label for="category_e_level3_nyeri_dada_gerd" class="custom-control-label">
                                            Nyeri dada tidak khas SKA (GERD, nyeri dada kanan pada anak muda, nyeri
                                            pasca trauma)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_neonatus_stabil"
                                            name="category_e_level3_neonatus_stabil" value="1">
                                        <label for="category_e_level3_neonatus_stabil"
                                            class="custom-control-label">Neonatus stabil</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_anak_berisik" name="category_e_level3_anak_berisik"
                                            value="1">
                                        <label for="category_e_level3_anak_berisik" class="custom-control-label">Anak
                                            berisik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_kejang_berhenti"
                                            name="category_e_level3_kejang_berhenti" value="1">
                                        <label for="category_e_level3_kejang_berhenti" class="custom-control-label">
                                            Kejang dan saat ini sudah berhenti</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_cedera_tungkai_deformitas"
                                            name="category_e_level3_cedera_tungkai_deformitas" value="1">
                                        <label for="category_e_level3_cedera_tungkai_deformitas"
                                            class="custom-control-label">
                                            Cedera tungkai dengan deformitas</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level3_risiko_menyakiti_diri"
                                            name="category_e_level3_risiko_menyakiti_diri" value="1">
                                        <label for="category_e_level3_risiko_menyakiti_diri"
                                            class="custom-control-label">
                                            Pasien psikiatri dengan risiko menyakiti diri sendiri</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_muntah_diare" name="category_e_level4_muntah_diare"
                                            value="1">
                                        <label for="category_e_level4_muntah_diare" class="custom-control-label">
                                            Muntah atau diare tanpa dehidrasi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_aspirasi_benda_asing"
                                            name="category_e_level4_aspirasi_benda_asing" value="1">
                                        <label for="category_e_level4_aspirasi_benda_asing"
                                            class="custom-control-label">
                                            Aspirasi benda asing tanpa distress pernapasan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_cedera_dada" name="category_e_level4_cedera_dada"
                                            value="1">
                                        <label for="category_e_level4_cedera_dada" class="custom-control-label">
                                            Cedera dada tanpa nyeri dan tanpa distress pernapasan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_inflamasi_benda_asing"
                                            name="category_e_level4_inflamasi_benda_asing" value="1">
                                        <label for="category_e_level4_inflamasi_benda_asing"
                                            class="custom-control-label">
                                            Inflamasi/benda asing</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_penglihatan_normal"
                                            name="category_e_level4_penglihatan_normal" value="1">
                                        <label for="category_e_level4_penglihatan_normal"
                                            class="custom-control-label">
                                            Mata dengan penglihatan normal</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_disfagia_tanpa_distress"
                                            name="category_e_level4_disfagia_tanpa_distress" value="1">
                                        <label for="category_e_level4_disfagia_tanpa_distress"
                                            class="custom-control-label">
                                            Disfagia tanpa distress pernapasan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_cedera_kepala_ringan"
                                            name="category_e_level4_cedera_kepala_ringan" value="1">
                                        <label for="category_e_level4_cedera_kepala_ringan"
                                            class="custom-control-label">
                                            Cedera kepala ringan tanpa penurunan kesadaran</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_trauma_ekstremitas_minor"
                                            name="category_e_level4_trauma_ekstremitas_minor" value="1">
                                        <label for="category_e_level4_trauma_ekstremitas_minor"
                                            class="custom-control-label">
                                            Trauma ekstremitas minor (terkilir, patah tulang, laserasi tak
                                            terkomplikasi)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_nyeri_perut_ringan"
                                            name="category_e_level4_nyeri_perut_ringan" value="1">
                                        <label for="category_e_level4_nyeri_perut_ringan"
                                            class="custom-control-label">
                                            Nyeri perut ringan tak spesifik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level4_gangguan_psikiatrik_stabil"
                                            name="category_e_level4_gangguan_psikiatrik_stabil" value="1">
                                        <label for="category_e_level4_gangguan_psikiatrik_stabil"
                                            class="custom-control-label">
                                            Gangguan psikiatrik yang tidak membahayakan diri sendiri dan orang
                                            lain</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_laserasi_ringan"
                                            name="category_e_level5_laserasi_ringan" value="1">
                                        <label for="category_e_level5_laserasi_ringan" class="custom-control-label">
                                            Laserasi ringan tidak membutuhkan jahitan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_kontrol_luka" name="category_e_level5_kontrol_luka"
                                            value="1">
                                        <label for="category_e_level5_kontrol_luka"
                                            class="custom-control-label">Kontrol luka</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_imunisasi" name="category_e_level5_imunisasi"
                                            value="1">
                                        <label for="category_e_level5_imunisasi"
                                            class="custom-control-label">Imunisasi</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_gejala_minor_lama"
                                            name="category_e_level5_gejala_minor_lama" value="1">
                                        <label for="category_e_level5_gejala_minor_lama" class="custom-control-label">
                                            Gejala minor gangguan yang sudah lama diderita</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_gejala_minor_baru"
                                            name="category_e_level5_gejala_minor_baru" value="1">
                                        <label for="category_e_level5_gejala_minor_baru" class="custom-control-label">
                                            Gejala minor baru yang tidak membahayakan</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_riwayat_psikiatrik"
                                            name="category_e_level5_riwayat_psikiatrik" value="1">
                                        <label for="category_e_level5_riwayat_psikiatrik"
                                            class="custom-control-label">
                                            Riwayat psikiatrik</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox"
                                            id="category_e_level5_pasien_kejiwaan_stabil"
                                            name="category_e_level5_pasien_kejiwaan_stabil" value="1">
                                        <label for="category_e_level5_pasien_kejiwaan_stabil"
                                            class="custom-control-label">
                                            Pasien kejiwaan yang stabil dan kondisi baik secara klinis</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Tanda Tanda Vital</h6>
                <x-adminlte-input wire:model="tekanan_darah" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="tekanan_darah" label="TD" />
                <x-adminlte-input wire:model="nadi" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="nadi" label="Nadi" />
                <x-adminlte-input wire:model="pernafasan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="pernafasan" label="Pernafasan" />
                <x-adminlte-input wire:model="suhu" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="suhu" label="Suhu" />
                <x-adminlte-input wire:model="spo2" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="spo2" label="Sp.O2" />
                <x-adminlte-input wire:model="gcs_e" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="gcs_e" label="GCS E" />
                <x-adminlte-input wire:model="gcs_v" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="gcs_v" label="GCS V" />
                <x-adminlte-input wire:model="gcs_m" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="gcs_m" label="GCS M" />
                <x-adminlte-input wire:model="pupil_kanan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="pupil_kanan" label="Pupil Kanan" />
                <x-adminlte-input wire:model="pupil_kiri" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="pupil_kiri" label="Pupil Kiri" />
                <x-adminlte-input wire:model="refleks_cahaya" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="refleks_cahaya" label="Reflek Cahaya" />
                <x-adminlte-input wire:model="akral" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="akral" label="Akral" />
                <x-adminlte-input wire:model="tinggi_badan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="tinggi_badan" label="TB" />
                <x-adminlte-input wire:model="berat_badan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="berat_badan" label="BB" />
                <x-adminlte-input wire:model="alergi_obat" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="alergi_obat" label="Alergi Obat" />
                <x-adminlte-textarea wire:model="alergi_makanan" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="alergi_makanan" label="Alergi Makanan" rows="2" />
                <x-adminlte-textarea wire:model="alergi_lainnya" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="alergi_lainnya" label="Alergi Lainnya" rows="2" />
                <x-adminlte-input wire:model="golongan_darah" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="golongan_darah" label="Gol. Darah" />
                <x-adminlte-input wire:model="rhesus" fgroup-class="row" label-class="text-left col-4"
                    igroup-class="col-8" igroup-size="sm" name="rhesus" label="Rhesus" />
            </div>
        </div>
</div>
<x-slot name="footerSlot">
    <x-adminlte-button theme="success" icon="fas fa-save" class="btn-sm" label="Simpan" wire:click="simpanTriase"
        wire:confirm='Apakah anda yakin akan simpan data ?' />
    <div wire:loading>
        <div class="spinner-border spinner-border-sm text-primary">
        </div>
        Loading ...
    </div>
    @if (flash()->message)
        <div class="text-{{ flash()->class }}" wire:loading.remove>
            Loading Result : {{ flash()->message }}
        </div>
    @endif
</x-slot>
</x-adminlte-card>
</div>
