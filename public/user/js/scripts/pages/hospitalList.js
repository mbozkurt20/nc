$(document).ready(function () {

    let hospitalDT = $("#hospitals").DataTable({
        "processing": true,
        "serverSide": true,
        responsive: true,
        "ajax": {
            url: datatableLink,
            type: 'GET'
        },
        autoWidth: false,
        columns: [
            // columns according to JSON
            {data: 'id', className: 'text-center'},
            {data: 'name'},
            {
                data: null, className: 'text-center', render: function (data) {
                    return data.personel_data != null ? data.personel_data.length : 0;
                },
                "searchable": false,
                "orderable": false,
            },
            {
                data: null, className: 'text-center', render: function (data) {
                    return (
                        '<div class="d-inline-flex">' +
                        '<a class="pr-1 dropdown-toggle hide-arrow text-primary" data-toggle="dropdown">' +
                        feather.icons['more-vertical'].toSvg({class: 'font-small-4'}) +
                        '</a>' +
                        '<div class="dropdown-menu dropdown-menu-right">' +
                        '<a type="button" onclick="$.hospitalUpdate(\'' + data.editLink + '\')" class="dropdown-item">' +
                        feather.icons['edit'].toSvg({class: 'mr-50 font-small-4'}) +
                        'Düzenle</a>' +
                        '<a type="button" onclick="$._dataDelete(' + data.id + ',\'' + data.deleteLink + '\')" class="dropdown-item delete-record">' +
                        feather.icons['trash-2'].toSvg({class: 'mr-50 font-small-4'}) +
                        'Sil</a>' +
                        '</div>' +
                        '</div>'
                    );
                },
                "searchable": false,
                "orderable": false,
            }
        ],

        order: [[0, 'desc']],
        dom:
            '<"d-flex justify-content-between align-items-center header-actions mx-1 row mt-75"' +
            '<"col-lg-12 col-xl-6" l>' +
            '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1"<"mr-1"f>B>>' +
            '>t' +
            '<"d-flex justify-content-between mx-2 row mb-1"' +
            '<"col-sm-12 col-md-6"i>' +
            '<"col-sm-12 col-md-6"p>' +
            '>',
        language: {
            url: "/vendors/js/tables/datatable/Turkish.json"
        },
        // Buttons with Dropdown
        buttons: [
            {
                text: 'Yeni Ekle',
                className: 'add-new btn btn-success mt-50',
                attr: {
                    'data-toggle': 'modal',
                    'data-target': '#new-hospital-modal'
                },
                init: function (api, node, config) {
                    $(node).removeClass('btn-secondary');
                }
            }
        ],


    });

    $.dataTableReload = function () {
        hospitalDT.ajax.reload();
    }

    $.hospitalUpdate = function (link) {
        let data = $.modalLoadingForm(link, "#modal-edit", [
            {"dataName": "name", "elementId": "#edit-name"},
            {"dataName": "logo", "elementId": ".hospital-logo", "type": "image"},
        ]);
    }


});
