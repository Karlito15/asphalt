const $table              = $('#Garage');
const GarageColumns = [];

// Function
function initTable () {
    $table.bootstrapTable({
        locale: 'en-US',
        // locale: 'fr-FR',
        // columns: GarageColumns,
        buttonsAlign: 'end',

        cache: false,

        icons: {
            paginationSwitchDown: 'fa-caret-square-down',
            paginationSwitchUp: 'fa-caret-square-up',
            refresh: 'fa-sync',
            toggleOff: 'fa-toggle-off',
            toggleOn: 'fa-toggle-on',
            columns: 'fa-th-list',
            fullscreen: 'fa-arrows-alt',
            detailOpen: 'fa-plus',
            detailClose: 'fa-minus'
        },
        iconSize: 'sm',
        iconsPrefix: 'fa',

        pageList: [20, 40, 60, 80, 100, 'all'],
        pageSize: 20,
        pagination: true,
        paginationHAlign: 'end',
        paginationVAlign: 'bottom',
        paginationLoop: true,

        search: true,
        searchAlign: 'start',
        searchAccentNeutralise: true,
        searchHighlight: true,
        searchTimeOut: 200,
        visibleSearch: false,

        silentSort: false,

        showButtonIcons: true,
        showButtonText: false,
        showColumns: true,
        showColumnsSearch: true,
        showColumnsToggleAll: true,
        showExtendedPagination: true,
        showFullscreen: false,
        showPaginationSwitch: true,
        showSearchButton: false,
        showSearchClearButton: true,
    })
}

// Start
initTable();
