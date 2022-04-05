$(document).ready(function () {

    let WorkingHoursDT = $("#workinghours").DataTable({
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
            {data: 'id'},
            {data:'user_data.name'},
            {data: 'date'},
            {data: 'time'},

            {
                data: null, name: "type", render: function (data) {
                    if(data.type===1){
                        return "Görüntülü"
                    }else if(data.type===2){
                        return "Sesli"
                    }else{
                        return "Mesajlaşma"
                    }
                }
            },
            {
                data: null, render: function (data) {
                    return (
                        '<div class="d-inline-flex">' +
                        '<a class="btn btn-default" href='+startlink+'>' +
                        feather.icons['play'].toSvg({class: 'font-small-6'}) +
                        '</a>' +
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

        ],


    });

    $.dataTableReload = function () {
        WorkingHoursDT.ajax.reload();
    }



});
