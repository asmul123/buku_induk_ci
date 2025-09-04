<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Data Cancel</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Kelola Data</a></li>
                            <li><a href="#">Data Cancel</a></li>
                            <li class="active">Upload</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">

        <?= $this->session->flashdata('pesan'); ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Upload Data Cancel</strong>
                    </div>
                    <form action="<?= base_url(); ?>upnilai/import" method="post" enctype="multipart/form-data" class="form-horizontal">
                        <div class="card-body card-block">
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="file-multiple-input" class=" form-control-label">Pilih File Master</label></div>
                                <div class="col-12 col-md-9"><input type="file" id="file-multiple-input" name="file" multiple="" class="form-control-file" accept=".csv"></div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="importSubmit" class="btn btn-primary btn-sm">
                                <i class="fa fa-dot-circle-o"></i> Upload
                            </button>
                            <button type="reset" class="btn btn-danger btn-sm">
                                <i class="fa fa-ban"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div><!-- .animated -->
</div><!-- .content -->