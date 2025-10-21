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
    dom: '<"row"<"col-sm-12"Bf>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    language: {
        url: "/assets/i18n/fr-FR.json"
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

// Fonction pour valider la structure de la table
function validateTableStructure($table) {
    const $thead = $table.find('thead');
    const $tbody = $table.find('tbody');

    if ($thead.length === 0 || $tbody.length === 0) {
        console.warn('DataTables: Table missing thead or tbody. Skipping initialization.', $table[0]);
        return false;
    }

    const headerCols = $thead.find('th').length;
    const firstRowCols = $tbody.find('tr:first td').length;

    if (headerCols === 0) {
        console.warn('DataTables: Table thead has no th elements. Skipping initialization.', $table[0]);
        return false;
    }

    if (firstRowCols > 0 && headerCols !== firstRowCols) {
        console.warn(`DataTables: Mismatch between header columns (${headerCols}) and first row columns (${firstRowCols}). Skipping initialization.`, $table[0]);
        return false;
    }

    return true;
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

        // Valider la structure de la table avant l'initialisation
        if (!validateTableStructure($table)) {
            return;
        }

        try {
            // Réinitialiser DataTables
            const dt = $table.DataTable(dataTableConfig);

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
    initializeSidebarSearch();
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

    // --- Sidebar Search Global Click Handler ---
    // This delegated handler will catch clicks on search results
    // and trigger Livewire navigation manually.
    $(document).on('click', '.sidebar-search-results .list-group-item a', function(e) {
        e.preventDefault();
        e.stopPropagation(); // Stop event from bubbling further

        const url = $(this).attr('href');

        // Close the search dropdown
        const searchWidget = $('[data-widget="sidebar-search"]');
        if (searchWidget.length) {
            searchWidget.SidebarSearch('close');
        }

        // Navigate
        Livewire.navigate(url);
    });
});

// Navigation Livewire 3.x (mode SPA)
document.addEventListener('livewire:navigated', function() {
    scheduleDataTableInit();
    initializeSidebarSearch();
});

// Avant navigation (nettoyage)
document.addEventListener('livewire:navigating', function() {
    cleanupAllDataTables();
    cleanupSidebarSearch();
});

// Événement personnalisé pour réinitialisation manuelle
document.addEventListener('reinit-datatable', function() {
    cleanupAllDataTables();
    setTimeout(() => {
        initializeDataTables();
    }, 200);
});

// --- Fin Integration DataTables + Livewire ---

// Re-initialize AdminLTE SidebarSearch widget
function initializeSidebarSearch() {
    const searchWidget = $('[data-widget="sidebar-search"]');
    // Only initialize if the widget hasn't been initialized yet
    if (searchWidget.length && !searchWidget.data('lte.sidebar-search')) {
        searchWidget.SidebarSearch();
    }
}

// Cleanup AdminLTE SidebarSearch widget
function cleanupSidebarSearch() {
    const searchWidget = $('[data-widget="sidebar-search"]');
    if (searchWidget.data('lte.sidebar-search')) {
        searchWidget.SidebarSearch('destroy');
    }
}

