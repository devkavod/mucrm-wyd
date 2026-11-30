<div class="col-12 col-lg-9">
    <div class="row">
        <div class="col">
            <div>
                <div>
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row panel-body-divided">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex no-block align-items-center">
                                                <div>
                                                    <h3><i class="icon-people"></i></h3>
                                                    <p class="text-muted">TOTAL DE CADASTRO</p>
                                                </div>
                                                <div class="ml-auto">
                                                    <h2 class="counter text-primary">
                                                        <?php 
                                                        $query = $this->db->query('SELECT * FROM users');
                                                        echo $query->num_rows();
                                                        ?>
                                                    </h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex no-block align-items-center">
                                                <div>
                                                    <h3><i class="icon-arrow-down-circle"></i></h3>
                                                    <p class="text-muted">TOTAL DOWNLOADS</p>
                                                </div>
                                                <div class="ml-auto">
                                                    <h2 class="counter text-cyan">
                                                        <?php 
                                                        $query = $this->db->query('SELECT * FROM contador_downloads');
                                                        echo $query->num_rows();
                                                        ?>
                                                    </h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="progress">
                                                <div class="progress-bar bg-cyan" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex no-block align-items-center">
                                                <div>
                                                    <h3><i class="icon-eyeglass"></i></h3>
                                                    <p class="text-muted">TOTAL DE VISITAS</p>
                                                </div>
                                                <div class="ml-auto">
                                                    <h2 class="counter text-purple">
                                                        <?php 
                                                        $query = $this->db->query('SELECT * FROM contador_visitas');
                                                        echo $query->num_rows();
                                                        ?>

                                                    </h2>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="progress">
                                                <div class="progress-bar bg-purple" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center">
                                        <div>
                                            <h3><i class="icon-basket-loaded"></i></h3>
                                            <p class="text-muted">TOTAL DE PINCODES</p>
                                        </div>
                                        <div class="ml-auto">
                                            <h2 class="counter text-success">
                                                <?php 
                                                    $query = $this->db->query('SELECT * FROM pincode');
                                                    echo $query->num_rows();
                                                ?>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>
