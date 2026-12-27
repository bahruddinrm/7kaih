{{-- <script src="{{ asset('template/guru/dist/assets/js/plugins/apexcharts.min.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/plugins/gmaps.min.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/plugins/jquery-ui.min.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/plugins/perfect-scrollbar.min.js') }}"></script> --}}
{{-- <script src="{{ asset('template/guru/dist/assets/js/icon/prism.js') }}"></script> --}}
{{-- <script src="{{ asset('template/guru/dist/assets/js/analytics.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/analytics.main.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/horizontal-menu.main.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/pcoded.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/pcoded.main.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/uikit.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/uikit.min.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/vendor-all.js') }}"></script>
<script src="{{ asset('template/guru/dist/assets/js/vendor-all.min.js') }}"></script>

@stack('scripts') --}}

<!-- Required Js -->
<script src="{{ asset('template/siswa/dist/assets/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('template/siswa/dist/assets/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('template/siswa/dist/assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('template/siswa/dist/assets/js/fonts/custom-font.js') }}"></script>
<script src="{{ asset('template/siswa/dist/assets/js/script.js') }}"></script>
<script src="{{ asset('template/siswa/dist/assets/js/theme.js') }}"></script>
<script src="{{ asset('template/siswa/dist/assets/js/plugins/feather.min.js') }}"></script>

@stack('scripts')

   
<script>
  layout_change('light');
</script>
   
<script>
  // font_change('Roboto');
</script>
 
<script>
  change_box_container('false');
</script>
 
<script>
  layout_caption_change('true');
</script>
   
<script>
  layout_rtl_change('false');
</script>
 
<script>
  preset_change('preset-1');
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const options = {
        chart: {
            type: 'bar',
            height: 350,
            toolbar: { show: false }
        },
        series: [{
            name: 'Progres',
            data: [90, 100, 80, 75, 85, 60, 70]
        }],
        xaxis: {
            categories: [
                'Bangun Pagi',
                'Beribadah',
                'Berolahraga',
                'Makan Sehat',
                'Gemar Belajar',
                'Bermasyarakat',
                'Tidur Cepat'
            ]
        },
        colors: ['#5e72e4'],
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '45%'
            }
        },
        dataLabels: {
            enabled: true
        }
    };

    // const chart = new ApexCharts(document.querySelector("#habitChart"), options);
    chart.render();
});
</script>