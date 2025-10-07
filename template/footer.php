</div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2025 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?= $main_url ?>asset/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= $main_url ?>asset/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= $main_url ?>asset/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= $main_url ?>asset/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= $main_url ?>asset/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<!-- AdminLTE -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<script>
function previewFoto(event) {
    const imgPreview = document.getElementById('preview-foto');
    imgPreview.src = URL.createObjectURL(event.target.files[0]);
}
</script>
<script>
  $(function () {
    $('#tblData').DataTable();
  });
</script>

<script>
    document.querySelector('button[name="reset"]').addEventListener('click', function(e){
        e.preventDefault();
        resetFormBarang();
    });  

</script>
<script>
   $(function(){
      let tema = sessionStorage.getItem('tema');
      if(tema){
        $('body').addClass(tema);
        $('#cekDark').prop('checked', true);
      }
      $(document).on('click', "#cekDark", function(){
        if($('#cekDark').is(':checked')){
          $('body').addClass('dark-mode');
          sessionStorage.setItem('tema', 'dark-mode');
        } else {
          $('body').removeClass('dark-mode');
          sessionStorage.removeItem('tema');
        }
      })
      $('#tblData').DataTable();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');

// buat elemen tooltip custom
const tooltipEl = document.createElement('div');
tooltipEl.classList.add('chartjs-tooltip');
document.body.appendChild(tooltipEl);

const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($bulanArr) ?>,
        datasets: [{
            label: 'Omset Penjualan',
            data: <?= json_encode($omzetArr) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart',
            delay: (ctx) => ctx.dataIndex * 300
        },
        plugins: {
            tooltip: {
                enabled: false, // matikan bawaan
        external: function(context) {
            const { chart, tooltip } = context;

            if (tooltip.opacity === 0) {
                tooltipEl.classList.remove('show');
                return;
            }

            if (tooltip.body) {
                const title = tooltip.title[0] || '';
                const body = tooltip.body[0].lines[0] || '';
                tooltipEl.innerHTML = `<strong>${title}</strong><br>${body}`;
            }

            // ambil posisi cursor langsung
            const canvasRect = chart.canvas.getBoundingClientRect();

            tooltipEl.style.left = (canvasRect.left + tooltip.caretX + window.scrollX) + 'px';
            tooltipEl.style.top  = (canvasRect.top + tooltip.caretY + window.scrollY) + 'px';

            tooltipEl.classList.add('show');
                }
            },
            chartAreaBorder: {
                borderColor: 'red',
                borderWidth: 2,
                borderDash: [5, 5],
                borderDashOffset: 2
            }
        }
    }
});
</script>


</body>

</html>