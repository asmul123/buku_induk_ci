        <div class="container mt-5">
            <div class="row">
                <!-- Masthead-->
                <section class="page-section bg-light" id="artikel">
                    <div class="text-center">
                        <h2 class="section-heading text-uppercase">"PENGAJUAN LAYANAN"</h2>
                    </div>
                    <form id="komentarForm" data-sb-form-api-token="API_TOKEN">
                        <div class="row align-items-stretch mb-5">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <!-- Name input-->
                                    <input class="form-control" id="name" type="text" placeholder="Nama lengkap"
                                        data-sb-validations="required" />
                                    <div class="invalid-feedback" data-sb-feedback="name:required">Kolom nama harus diisi.</div>
                                </div>
                                <div class="form-group mb-3">
                                    <!-- Email address input-->
                                    <input class="form-control" id="rt" type="text" placeholder="RT"
                                        data-sb-validations="required" />
                                    <div class="invalid-feedback" data-sb-feedback="rt:required">Kolom RT harus diisi.</div>
                                </div>
                                <div class="form-group mb-3">
                                    <!-- Email address input-->
                                    <input class="form-control" id="rw" type="text" placeholder="RW"
                                        data-sb-validations="required" />
                                    <div class="invalid-feedback" data-sb-feedback="rw:required">Kolom RW harus diisi.</div>
                                </div>
                                
                                <div class="form-group form-group-textarea mb-md-0">
                                    <!-- Message input-->
                                    <textarea class="form-control" rows="4" id="message" placeholder="Catatan Tambahan"
                                        data-sb-validations="required"></textarea>
                                    <div class="invalid-feedback" data-sb-feedback="message:required">Kolom Catatan harus diisi.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                
                                <div class="form-group mb-3">
                                PERSYARATAN
                                </div>
                                <div class="form-group mb-3">
                                    KTP
                                    <!-- Email address input-->
                                    <input class="form-control" id="ktp" type="file" placeholder="KTP" />
                                </div>
                                <div class="form-group mb-3">
                                    KARTU KELUARGA
                                    <!-- Email address input-->
                                    <input class="form-control" id="ktp" type="file" placeholder="KTP" />
                                </div>
                                <div class="form-group mb-3">
                                    PENGANTAR DARI RT/RW
                                    <!-- Email address input-->
                                    <input class="form-control" id="ktp" type="file" placeholder="KTP" />
                                </div>
                            </div>
                        </div>
                        <div class="d-none" id="submitSuccessMessage">
                            <div class="text-center text-white mb-3">
                                <div class="fw-bolder">Form submission successful!</div>
                                To activate this form, sign up at
                                <br />
                                <a
                                    href="https://startbootstrap.com/solution/komentar-forms">https://startbootstrap.com/solution/komentar-forms</a>
                            </div>
                        </div>
                        <div class="d-none" id="submitErrorMessage">
                            <div class="text-center text-danger mb-3">Error sending message!</div>
                        </div>
                        <!-- Submit Button-->
                        <div class="text-center"><button class="btn btn-primary btn-xl text-uppercase disabled"
                                id="submitButton" type="submit">kirim</button></div>
                    </form>
                </section>
            </div>
        </div>