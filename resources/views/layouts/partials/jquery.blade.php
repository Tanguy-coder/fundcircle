<!-- jQuery -->
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('assets/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Plugins -->
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js') }}"></script>
<script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/inputmask/jquery.inputmask.min.js') }}"></script>
<script src="{{ asset('assets/plugins/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
<script src="{{ asset('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bs-stepper/js/bs-stepper.min.js') }}"></script>
<script src="{{ asset('assets/plugins/dropzone/min/dropzone.min.js') }}"></script>
<script src="{{ asset('assets/plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sparklines/sparkline.js') }}"></script>
<script src="{{ asset('assets/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<script src="{{ asset('assets/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-validation/additional-methods.min.js') }}"></script>

<!-- DataTables  & Plugins -->
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

<!-- DataTables Buttons Core -->
<script src="{{ asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>

<!-- DataTables Buttons Dependencies -->
<script src="{{ asset('assets/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('assets/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('assets/plugins/pdfmake/vfs_fonts.js') }}"></script>

<!-- DataTables Buttons Extensions -->
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

<!-- DataTables Buttons Bootstrap 4 Integration -->
<script src="{{ asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>

<!-- AdminLTE App -->
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>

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

// --- Integration DataTables avec Livewire 3.x - VERSION FINALE ---

// Configuration globale DataTables
const dataTableConfig = {
    responsive: true,
    lengthChange: false,
    autoWidth: false,
    paging: true,
    searching: true,
    ordering: true,
    info: true,
    buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
    dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    language: {
        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
    }
};

// Variable pour éviter les initialisations multiples
let isInitializing = false;

// Fonction de destruction complète
function destroyDataTable($table) {
    if ($.fn.DataTable.isDataTable($table)) {
        const dt = $table.DataTable();

        // Supprimer explicitement les boutons
        try {
            const $buttonsContainer = dt.buttons().container();
            if ($buttonsContainer.length) {
                $buttonsContainer.remove();
            }
        } catch (e) {
            // Ignorer les erreurs si les boutons n'existent pas
        }

        // Destruction complète
        dt.destroy(true);
    }

    // Nettoyer le wrapper s'il existe
    const $wrapper = $table.closest('.dataTables_wrapper');
    if ($wrapper.length) {
        // Extraire la table du wrapper
        $table.insertBefore($wrapper);
        $wrapper.remove();
    }

    // Nettoyer les attributs DataTables
    $table.removeClass('dataTable no-footer dtr-inline collapsed');
    $table.removeAttr('id role aria-describedby style');
}

// Fonction d'initialisation unique et robuste
function initializeDataTables() {
    // Éviter les initialisations simultanées
    if (isInitializing) {
        return;
    }

    isInitializing = true;

    $('.datatable').each(function() {
        const $table = $(this);

        // Vérifier que la table existe dans le DOM
        if (!document.body.contains($table[0])) {
            return;
        }

        // Destruction complète avant réinitialisation
        destroyDataTable($table);

        try {
            // Réinitialiser DataTables
            const dt = $table.DataTable(dataTableConfig);

            // Forcer le positionnement des boutons avec un délai
            setTimeout(() => {
                const $buttonsContainer = dt.buttons().container();
                const $wrapper = $table.closest('.dataTables_wrapper');
                const $targetDiv = $wrapper.find('.col-md-6:first');

                if ($targetDiv.length && $buttonsContainer.length) {
                    // Vider et ajouter les boutons
                    $targetDiv.empty().append($buttonsContainer);

                    // Forcer l'affichage
                    $buttonsContainer.show().css({
                        'display': 'inline-block',
                        'margin-bottom': '0'
                    });
                }
            }, 50);

        } catch (error) {
            console.error('Erreur DataTables:', error);
        }
    });

    isInitializing = false;
}

// Fonction de nettoyage complet
function cleanupAllDataTables() {
    $('.datatable').each(function() {
        destroyDataTable($(this));
    });

    // Supprimer les wrappers orphelins
    $('.dataTables_wrapper').each(function() {
        if ($(this).find('.datatable').length === 0) {
            $(this).remove();
        }
    });
}

// Variable de temporisation pour éviter les appels multiples
let initTimeout = null;

function scheduleDataTableInit() {
    if (initTimeout) {
        clearTimeout(initTimeout);
    }

    initTimeout = setTimeout(() => {
        if (document.querySelector('.datatable')) {
            initializeDataTables();
        }
    }, 150);
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    scheduleDataTableInit();
});

// Configuration des hooks Livewire 3.x
document.addEventListener('livewire:init', () => {
    // Hook après la mise à jour du DOM
    Livewire.hook('morph.updated', ({ el, component }) => {
        scheduleDataTableInit();
    });

    // Hook après le commit complet
    Livewire.hook('commit', ({ component }) => {
        scheduleDataTableInit();
    });

    // Hook avant la mise à jour (nettoyage préventif)
    Livewire.hook('morph.updating', ({ el }) => {
        const $el = $(el);
        if ($el.hasClass('datatable') || $el.find('.datatable').length) {
            const $table = $el.hasClass('datatable') ? $el : $el.find('.datatable');
            destroyDataTable($table);
        }
    });
});

// Navigation Livewire 3.x (mode SPA)
document.addEventListener('livewire:navigated', function() {
    scheduleDataTableInit();
});

// Avant navigation (nettoyage)
document.addEventListener('livewire:navigating', function() {
    cleanupAllDataTables();
});

// Événement personnalisé pour réinitialisation manuelle
document.addEventListener('reinit-datatable', function() {
    cleanupAllDataTables();
    setTimeout(() => {
        initializeDataTables();
    }, 200);
});

// --- Fin Integration DataTables + Livewire ---
</script>


