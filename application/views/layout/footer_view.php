</div>
</div>
<footer>
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-3">
                    <h2 class="f-title">Discover With Us</h2>
                    <ul>
                        <li><a href="#">Bookings</a></li>
                        <li><a href="#">Destinations</a></li>
                        <li><a href="#">Events</a></li>
                        <li><a href="#">Shopping</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h2 class="f-title">Business</h2>
                    <ul>
                        <li><a href="#">About Company</a></li>
                        <li><a href="#">About Qatar</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h2 class="f-title">Help</h2>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Privacy policy</a></li>
                        <li><a href="#">Terms and conditions</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h2 class="f-title">Our Contact</h2>
                    <ul>
                        <li><a href="tel:+97430150800">+97430150800</a></li>
                        <li><a href="mailto:info@oryx.com">info@oryx.com</a></li>
                        <li><a href="#">Address lines floor 2 door 12, Doha, Qatar</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bot">
        <div class="container">
            <div class="f-b-area">
                <div>
                    <span>Let’s Stay Connected</span>
                    <a href="https://www.instagram.com/doryx.qa/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/people/Doryx-Tourism/" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://x.com/Doryx_qa" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
                <div>
                    <span>© 2025 Oryx. All Rights Reserved.</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Login Modal -->
<!-- <div class="modal login-modal fade" id="login" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title" id="loginModalLabel">Login to Doha Oryx</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="login.html" method="post">
                    <div class="user-l-ico">
                        < -->

    <!-- Bootstrap 5 JS and dependencies -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script> 
    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script> -->

    <!-- Chart.js Scripts -->
    <script>
        // Total Booking Report (Line Chart)
        var ctxLine = document.getElementById('lineChart').getContext('2d');
        var lineChart = new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Total Bookings',
                    data: [20, 35, 50, 60],
                    borderColor: 'rgba(75, 192, 192, 1)',
                    tension: 0.1
                }]
            }
        });

        // Booking Overview (Pie Chart)
        var ctxPie = document.getElementById('pieChart').getContext('2d');
        var pieChart = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: ['Completed', 'Pending', 'Canceled'],
                datasets: [{
                    data: [55, 30, 15],
                    backgroundColor: ['#28a745', '#ffc107', '#dc3545']
                }]
            }
        });

        // Upcoming, Pending, and Canceled (Bar Chart)
        var ctxBar = document.getElementById('barChart').getContext('2d');
        var barChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Upcoming', 'Pending', 'Canceled'],
                datasets: [{
                    label: 'Bookings',
                    data: [50, 30, 20],
                    backgroundColor: ['#17a2b8', '#ffc107', '#dc3545']
                }]
            }
        });
    </script>
 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var sidebarMenu = document.getElementById("sidebarMenu");
      var navbarToggler = document.querySelector(".navbar-toggler");

      navbarToggler.addEventListener("click", function() {
        sidebarMenu.classList.toggle("active");
      });
    });

  $(document).ready(function() {
    $('.selectbox').select2();
  });

      $(document).ready(function() {
    $('#data-tables').DataTable();
  });
  
  

  
     $(document).ready(function() {
    $('.datepicker').datepicker({
      format: 'yyyy-mm-dd',
      todayHighlight: true,
      autoclose: true
    });
  });

     
  </script>
<!-- jQuery 2.2.3 -->
<script src="<?php echo base_url();?>plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo base_url();?>dist/js/jquery-ui.min.js"></script>

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<!-- Bootstrap 3.3.6 -->


<!-- Morris.js charts -->
<script src="<?php echo base_url();?>dist/js/raphael-min.js"></script>
<!--<script src="plugins/morris/morris.min.js"></script>-->
<!-- Sparkline -->
<script src="<?php echo base_url();?>plugins/sparkline/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="<?php echo base_url();?>plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="<?php echo base_url();?>plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo base_url();?>plugins/knob/jquery.knob.js"></script>
<!-- daterangepicker -->
<script src="<?php echo base_url();?>dist/js/moment.min.js"></script>
<script src="<?php echo base_url();?>plugins/daterangepicker/daterangepicker.js"></script>
<!-- datepicker -->
<script src="<?php echo base_url();?>plugins/datepicker/bootstrap-datepicker.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?php echo base_url();?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- bootstrap time picker -->
<script src="<?php echo base_url();?>plugins/timepicker/bootstrap-timepicker.min.js"></script>
<!-- bootstrap date time picker -->
<script src="<?php echo base_url();?>plugins/datetimepicker/bootstrap-datetimepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
 
<!-- Slimscroll -->
<script src="<?php echo base_url();?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo base_url();?>plugins/fastclick/fastclick.js"></script>
<!-- iCheck 1.0.1 -->
<script src="<?php echo base_url();?>plugins/iCheck/icheck.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url();?>dist/js/app.min.js"></script>

<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!-- DataTables -->
<!--<script src="<?php echo base_url();?>plugins/datatables/jquery.dataTables.min.js"></script>-->
<!--<script src="<?php echo base_url();?>plugins/datatables/dataTables.bootstrap.min.js"></script>-->
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url();?>dist/js/demo.js"></script>
<script src="<?=base_url('assets/js/jquery-confirm.min.js')?>"></script>
<script src="<?=base_url('assets/js/jquery.toast.min.js')?>"></script>

  
</body>

</html>