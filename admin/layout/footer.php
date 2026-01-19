 </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
      Anything you want
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- Bootstrap 4 -->
<script src="<?= $base ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="<?= $base ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= $base ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= $base ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= $base ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= $base ?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= $base ?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= $base ?>plugins/jszip/jszip.min.js"></script>
<script src="<?= $base ?>plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= $base ?>plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?= $base ?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?= $base ?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?= $base ?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= $base ?>dist/js/adminlte.min.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>