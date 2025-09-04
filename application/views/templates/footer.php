<!--**********************************
            Footer start
        ***********************************-->
<div class="footer">
    <div class="copyright">
        <p>Copyright © Designed &amp; Developed by <a href="#" target="_blank">SIJ</a> 2021</p>
        <p>Distributed by <a href="https://themewagon.com/" target="_blank">Themewagon</a></p>
    </div>
</div>
<!--**********************************
            Footer end
        ***********************************-->

<!--**********************************
           Support ticket button start
        ***********************************-->

<!--**********************************
           Support ticket button end
        ***********************************-->


</div>
<!--**********************************
        Main wrapper end
    ***********************************-->

<!--**********************************
        Scripts
    ***********************************-->
<!-- Required vendors -->
<script src="<?= base_url(); ?>public/vendor/global/global.min.js"></script>
<script src="<?= base_url(); ?>public/js/quixnav-init.js"></script>
<script src="<?= base_url(); ?>public/js/custom.min.js"></script>


<!-- Vectormap -->
<script src="<?= base_url(); ?>public/vendor/raphael/raphael.min.js"></script>
<script src="<?= base_url(); ?>public/vendor/morris/morris.min.js"></script>


<script src="<?= base_url(); ?>public/vendor/circle-progress/circle-progress.min.js"></script>
<script src="<?= base_url(); ?>public/vendor/chart.js/Chart.bundle.min.js"></script>

<script src="<?= base_url(); ?>public/vendor/gaugeJS/dist/gauge.min.js"></script>

<!--  flot-chart js -->
<script src="<?= base_url(); ?>public/vendor/flot/jquery.flot.js"></script>
<script src="<?= base_url(); ?>public/vendor/flot/jquery.flot.resize.js"></script>

<!-- Owl Carousel -->
<script src="<?= base_url(); ?>public/vendor/owl-carousel/js/owl.carousel.min.js"></script>

<!-- Counter Up -->
<script src="<?= base_url(); ?>public/vendor/jqvmap/js/jquery.vmap.min.js"></script>
<script src="<?= base_url(); ?>public/vendor/jqvmap/js/jquery.vmap.usa.js"></script>
<script src="<?= base_url(); ?>public/vendor/jquery.counterup/jquery.counterup.min.js"></script>


<!-- <script src="<?= base_url(); ?>public/js/dashboard/dashboard-1.js"></script> -->
<script>
    (function($) {
        "use strict";



        // Morris bar chart
        Morris.Bar({
            element: 'morris-bar-chart',
            data: [
                <?php
                $tapel = $this->Pd_model->getTapel('ASC');
                foreach ($tapel as $tp) :
                    $tahun_awal = substr($tp['tahun_ajaran_id'], 2);
                    $tahun_akhir = $tahun_awal + 1;
                    $nis = $tahun_awal . $tahun_akhir . "10";
                    $jp = $this->Pd_model->countPDTA($nis, 'P');
                    $jk = $this->Pd_model->countPDTA($nis, 'L');
                    $jml = $jp + $jk;
                ?> {
                        y: '<?= $tp['tahun_ajaran_id'] ?>',
                        a: <?= $jk ?>,
                        b: <?= $jp ?>,
                        c: <?= $jml ?>
                    },
                <?php endforeach; ?>
            ],
            xkey: 'y',
            ykeys: ['a', 'b', 'c'],
            labels: ['L', 'P', 'JML'],
            barColors: ['#343957', '#5873FE', '#7AB2FA'],
            hideHover: 'auto',
            gridLineColor: '#eef0f2',
            resize: true
        });

        $('#info-circle-card').circleProgress({
            value: 0.70,
            size: 100,
            fill: {
                gradient: ["#a389d5"]
            }
        });

        $('.testimonial-widget-one .owl-carousel').owlCarousel({
            singleItem: true,
            loop: true,
            autoplay: false,
            //        rtl: true,
            autoplayTimeout: 2500,
            autoplayHoverPause: true,
            margin: 10,
            nav: false,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }
        });

        $('#vmap13').vectorMap({
            map: 'usa_en',
            backgroundColor: 'transparent',
            borderColor: 'rgb(88, 115, 254)',
            borderOpacity: 0.25,
            borderWidth: 1,
            color: 'rgb(88, 115, 254)',
            enableZoom: true,
            hoverColor: 'rgba(88, 115, 254)',
            hoverOpacity: null,
            normalizeFunction: 'linear',
            scaleColors: ['#b6d6ff', '#005ace'],
            selectedColor: 'rgba(88, 115, 254, 0.9)',
            selectedRegions: null,
            showTooltip: true,
            // onRegionClick: function(element, code, region) {
            //     var message = 'You clicked "' +
            //         region +
            //         '" which has the code: ' +
            //         code.toUpperCase();

            //     alert(message);
            // }
        });

        var nk = document.getElementById("sold-product");
        // nk.height = 50
        new Chart(nk, {
            type: 'pie',
            data: {
                defaultFontFamily: 'Poppins',
                datasets: [{
                    data: [45, 25, 20, 10],
                    borderWidth: 0,
                    backgroundColor: [
                        "rgba(89, 59, 219, .9)",
                        "rgba(89, 59, 219, .7)",
                        "rgba(89, 59, 219, .5)",
                        "rgba(89, 59, 219, .07)"
                    ],
                    hoverBackgroundColor: [
                        "rgba(89, 59, 219, .9)",
                        "rgba(89, 59, 219, .7)",
                        "rgba(89, 59, 219, .5)",
                        "rgba(89, 59, 219, .07)"
                    ]

                }],
                labels: [
                    "one",
                    "two",
                    "three",
                    "four"
                ]
            },
            options: {
                responsive: true,
                legend: false,
                maintainAspectRatio: false
            }
        });



    })(jQuery);

    (function($) {
        "use strict";

        var data = [],
            totalPoints = 300;

        function getRandomData() {

            if (data.length > 0)
                data = data.slice(1);

            // Do a random walk

            while (data.length < totalPoints) {

                var prev = data.length > 0 ? data[data.length - 1] : 50,
                    y = prev + Math.random() * 10 - 5;

                if (y < 0) {
                    y = 0;
                } else if (y > 100) {
                    y = 100;
                }

                data.push(y);
            }

            // Zip the generated y values with the x values

            var res = [];
            for (var i = 0; i < data.length; ++i) {
                res.push([i, data[i]])
            }

            return res;
        }

        // Set up the control widget

        var updateInterval = 30;
        $("#updateInterval").val(updateInterval).change(function() {
            var v = $(this).val();
            if (v && !isNaN(+v)) {
                updateInterval = +v;
                if (updateInterval < 1) {
                    updateInterval = 1;
                } else if (updateInterval > 3000) {
                    updateInterval = 3000;
                }
                $(this).val("" + updateInterval);
            }
        });

        var plot = $.plot("#cpu-load", [getRandomData()], {
            series: {
                shadowSize: 0 // Drawing is faster without shadows
            },
            yaxis: {
                min: 0,
                max: 100
            },
            xaxis: {
                show: false
            },
            colors: ["#007BFF"],
            grid: {
                color: "transparent",
                hoverable: true,
                borderWidth: 0,
                backgroundColor: 'transparent'
            },
            tooltip: true,
            tooltipOpts: {
                content: "Y: %y",
                defaultTheme: false
            }


        });

        function update() {

            plot.setData([getRandomData()]);

            // Since the axes don't change, we don't need to call plot.setupGrid()

            plot.draw();
            setTimeout(update, updateInterval);
        }

        update();


    })(jQuery);


    const wt = new PerfectScrollbar('.widget-todo');
    const wtl = new PerfectScrollbar('.widget-timeline');
</script>


<!-- Datatable -->
<script src="<?= base_url(); ?>public/vendor/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url(); ?>public/js/plugins-init/datatables.init.js"></script>
<script>
    $(function() {
        // bind change event to select
        $('#semester_id').on('change', function() {
            var url = $(this).val(); // get selected value
            if (url) { // require a URL
                window.location = url; // redirect
            }
            return false;
        });
        $('#rombel_id').on('change', function() {
            var url = $(this).val(); // get selected value
            if (url) { // require a URL
                window.location = url; // redirect
            }
            return false;
        });
    });
</script>

</body>

</html>