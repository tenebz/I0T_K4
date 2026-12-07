            {{-- ============ VIEW: SYNC (nama sampel & data yang belum bernama) ============ --}}
            <template x-if="view === 'sinkron'">
                <div class="view" :class="viewClass">
                    <section id="sinkron-page" class="card eval" aria-label="Sample">
                        <div class="section-head">
                            <div>
                                <h2 class="section-title sm"><span :class="{ 'only-desktop': !activeTrial }">Sample</span><span class="only-phone" x-show="!activeTrial">No active trial</span></h2>
                                <p class="section-sub" :class="{ 'only-desktop': !activeTrial }" x-text="activeTrial ? 'Recording “' + activeTrial.name + '”. New readings are saved under this name.' : 'No sample is being recorded. Write a name, then start.'"></p>
                                <p class="section-sub only-phone" x-show="!activeTrial">Start a trial to begin recording. Every reading the device sends — pH, TDS, turbidity, and temperature — is evaluated automatically.</p>
                            </div>
                            <template x-if="activeTrial">
                                <div class="cta-actions">
                                    <button type="button" class="btn-outline btn" @click="endTrial()">End this trial</button>
                                    <button type="button" class="btn-soft btn" :class="{ 'is-loading': sync === 'loading' }" @click="doSync()" :disabled="syncDisabled" x-text="sync === 'loading' ? 'Syncing…' : 'Sync now'">Sync now</button>
                                </div>
                            </template>
                        </div>
                        <form class="sample-form" @submit.prevent="submitTrialName()">
                            <label for="nama-sampel" class="sr-only">New sample name</label>
                            <input id="nama-sampel" class="field" type="text" x-model="trialNameInput" maxlength="255" placeholder="Sample name, e.g. Air Mineral" autocomplete="off">
                            <button type="submit" class="btn-primary btn" :disabled="trialStarting">Start new sample</button>
                        </form>
                        <template x-if="trialNameError">
                            <p class="field-error" role="alert" x-text="trialNameError"></p>
                        </template>
                        <template x-if="activeTrial">
                            <p class="footnote">Starting a new sample ends “<span x-text="activeTrial.name"></span>”.</p>
                        </template>
                    </section>

                    <section class="card eval" aria-label="Data without a name">
                        <div class="section-head">
                            <div>
                                <h2 class="section-title sm">Data without a name</h2>
                                <p class="section-sub">Readings received while no sample was recording. Name them to move them to Evaluation.</p>
                            </div>
                        </div>
                        <template x-if="dataLepas.length === 0">
                            <p class="footnote">No unnamed data.</p>
                        </template>
                        <template x-if="dataLepas.length > 0">
                            <div class="table-wrap">
                                <table class="table compact">
                                    <thead>
                                    <tr>
                                        <th scope="col"><input type="checkbox" aria-label="Select all readings" :checked="lepasDipilih.length === dataLepas.length" @change="pilihSemua($event.target.checked)"></th>
                                        <th scope="col">Date &amp; Time</th>
                                        <template x-for="h in sensorHeaders" :key="h.key">
                                            <th scope="col" class="num" x-text="h.label"></th>
                                        </template>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <template x-for="r in dataLepas" :key="r.id">
                                        <tr @click="togglePilih(r.id)">
                                            <td><input type="checkbox" :aria-label="'Select reading ' + r.tanggal + ' ' + r.jam" :checked="!lepasDilewati.includes(r.id)" @click.stop="togglePilih(r.id)"></td>
                                            <td class="cell-date"><span style="color: inherit" x-text="r.tanggal"></span> <span x-text="'· ' + r.jam + ' WIB'"></span></td>
                                            <td class="num" x-text="r.ph"></td>
                                            <td class="num" x-text="r.tds ?? '—'"></td>
                                            <td class="num" x-text="r.kekeruhan ?? '—'"></td>
                                            <td class="num" x-text="r.suhu"></td>
                                        </tr>
                                    </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                        <template x-if="dataLepas.length > 0">
                            <form class="sample-form" @submit.prevent="simpanData()">
                                <label for="nama-data" class="sr-only">Name for the selected data</label>
                                <input id="nama-data" class="field" type="text" x-model="namaData" maxlength="255" placeholder="What is this data? e.g. Air Mineral" autocomplete="off">
                                <button type="submit" class="btn-primary btn" :disabled="menyimpanData || lepasDipilih.length === 0" x-text="'Save ' + lepasDipilih.length + ' to Evaluation'"></button>
                            </form>
                        </template>
                        <template x-if="namaDataError">
                            <p class="field-error" role="alert" x-text="namaDataError"></p>
                        </template>
                    </section>
                </div>
            </template>
