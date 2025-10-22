<!-- jQuery -->
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}" data-navigate-once></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('assets/plugins/jquery-ui/jquery-ui.min.js') }}" data-navigate-once></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script data-navigate-once>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}" data-navigate-once></script>

<!-- Plugins -->
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/inputmask/jquery.inputmask.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/bs-stepper/js/bs-stepper.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/dropzone/min/dropzone.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/chart.js/Chart.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/sparklines/sparkline.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/jqvmap/jquery.vmap.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/jqvmap/maps/jquery.vmap.usa.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/jquery-knob/jquery.knob.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/summernote/summernote-bs4.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/jquery-validation/jquery.validate.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/jquery-validation/additional-methods.min.js') }}" data-navigate-once></script>

<!-- DataTables  & Plugins -->
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}" data-navigate-once></script>

<!-- DataTables Buttons Core -->
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}" data-navigate-once></script>

<!-- DataTables Buttons Dependencies -->
<script src="{{ asset('assets/plugins/jszip/jszip.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/pdfmake/pdfmake.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/pdfmake/vfs_fonts.js') }}" data-navigate-once></script>

<!-- DataTables Buttons Extensions -->
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.html5.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.print.min.js') }}" data-navigate-once></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.colVis.min.js') }}" data-navigate-once></script>

<!-- DataTables Buttons Bootstrap 4 Integration -->
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}" data-navigate-once></script>

<!-- AdminLTE App -->
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}" data-navigate-once></script>

<!-- Page specific script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ icons: { time: 'far fa-clock' } });

    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    })

    $("input[data-bootstrap-switch]").each(function(){
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    })
  })

  // BS-Stepper Init
  document.addEventListener('DOMContentLoaded', function () {
    if (document.querySelector('.bs-stepper')) {
        window.stepper = new Stepper(document.querySelector('.bs-stepper'))
    }
  })

  // DropzoneJS Demo Code Start
  Dropzone.autoDiscover = false

  var previewNode = document.querySelector("#template")
  if (previewNode) {
      previewNode.id = ""
      var previewTemplate = previewNode.parentNode.innerHTML
      previewNode.parentNode.removeChild(previewNode)

      var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
          url: "/target-url", // Set the url
          thumbnailWidth: 80,
          thumbnailHeight: 80,
          parallelUploads: 20,
          previewTemplate: previewTemplate,
          autoQueue: false, // Make sure the files aren't queued until manually added
          previewsContainer: "#previews", // Define the container to display the previews
          clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
      })

      myDropzone.on("addedfile", function(file) {
          // Hookup the start button
          file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
      })

      // Update the total progress bar
      myDropzone.on("totaluploadprogress", function(progress) {
          document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
      })

      myDropzone.on("sending", function(file) {
          // Show the total progress bar when upload starts
          document.querySelector("#total-progress").style.opacity = "1"
          // And disable the start button
          file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
      })

      // Hide the total progress bar when nothing's uploading anymore
      myDropzone.on("queuecomplete", function(progress) {
          document.querySelector("#total-progress").style.opacity = "0"
      })

      // Setup the buttons for all transfers
      if (document.querySelector("#actions .start")) {
          document.querySelector("#actions .start").onclick = function() {
              myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
          }
      }
      if (document.querySelector("#actions .cancel")) {
          document.querySelector("#actions .cancel").onclick = function() {
              myDropzone.removeAllFiles(true)
          }
      }
  }
  // DropzoneJS Demo Code End

  // --- Global Livewire/Select2 Integration ---
  function setupSelect2Listeners() {
      // This function attaches a 'change' listener to all Select2 fields with a wire:model
      $('.select2bs4, .select2').each(function() {
          // Avoid attaching the listener multiple times
          if ($(this).data('select2-listener-attached')) {
              return;
          }
          $(this).on('change', function() {
              const model = $(this).attr('wire:model.defer') || $(this).attr('wire:model');
              if (model) {
                  // Find the parent Livewire component and set the value
                  let component = Livewire.find($(this).closest('[wire\\:id]').attr('wire:id'));
                  if (component) {
                      component.set(model, $(this).val());
                  }
              }
          }).data('select2-listener-attached', true); // Mark as attached
      });
  }

  // Initial setup on page load
  $(function() {
      setupSelect2Listeners();
  });

  // Setup after each Livewire update
  document.addEventListener('livewire:init', () => {
      Livewire.hook('message.processed', (message, component) => {
          // Re-initialize Select2 styles, then re-attach listeners
          $('.select2bs4').select2({ theme: 'bootstrap4' });
          $('.select2').select2();
          setupSelect2Listeners();
      });
  });
  // --- End Global Livewire/Select2 Integration ---

</script>

<!-- Include Animate.css pour les animations si pas déjà fait -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<script>
    window.addEventListener('alert', event => {
        const { type, message } = event.detail;

        if (window.Swal) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-center',           // Centré en haut pour plus de visibilité
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                background: type === 'success' ? '#d1fae5' :
                            type === 'error'   ? '#fee2e2' :
                            type === 'warning' ? '#fef3c7' : '#e0f2fe',
                color: type === 'success' ? '#065f46' :
                    type === 'error'   ? '#991b1b' :
                    type === 'warning' ? '#92400e' : '#1e3a8a',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-gray-300 p-2',
                    title: 'text-center font-medium text-lg', // Le titre est maintenant plus grand (text-lg)
                    icon: 'text-xl',
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp animate__faster'
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: type,
                title: message
            });
        } else {
            alert(message);
        }
    });
</script>



