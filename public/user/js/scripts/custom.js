$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('div.alert').delay(4000).slideUp(300);

    $.errorAlert = function (message, title = 'Uyarı!') {
        $.alert({
            title: title,
            theme: 'modern',
            content: message,
            buttons: {
                cancel: {
                    text: 'Tamam',
                }
            },
        });
    }

    $.successAlert = function (message, title = 'Tebrikler!', footerMessage = "") {
        Swal.fire({
            icon: 'success',
            title: title,
            html: message,
            footer: footerMessage,
            customClass: {
                confirmButton: 'btn btn-primary',
            },
            confirmButtonText: 'Tamam',
            buttonsStyling: false
        });

    }

    $.modalLoadingForm = function (link, formElem = null, formElements = null, formId = null, data = [], reqType = "GET", contentType = false, processData = false) {
        let ajaxRet;
        $.ajax({
            url: link,
            data: data,
            dataType: "JSON",
            type: reqType,
            contentType: contentType,
            processData: processData,
            success: function (ret) {
                $.each(formElements, function (key, val) {
                    let dataEx = val['dataName'].split('.');
                    let data = "";
                    if (dataEx.length > 1) {
                        data = ret[dataEx[0]];
                        for (let i = 1; i < dataEx.length; i++) {
                            data = data[dataEx[i]];
                        }
                    } else {
                        data = ret[val['dataName']];
                    }
                    if (val['type'] == "p") {
                        $(val['elementId']).html(data);
                    } else if (val['type'] == "datepicker") {
                        $(formElem).find(val['elementId']).flatpickr({
                            enableTime: true,
                            static: true
                        }).setDate(data, false, "Y-m-d h:i K");

                    } else if (val['type'] == "datepickerDateOnly") {
                        $(formElem).find(val['elementId']).flatpickr({
                            locale: "tr"
                        }).setDate(data, false, "Y-m-d");

                    } else if (val['type'] == "datepickerDateOnly-dt") {
                        data = data.replace(' ', 'T')
                        $(formElem).find(val['elementId']).flatpickr({
                            locale: "tr",
                            "enableTime": true,
                        }).setDate(data, false, "Y-m-d H:i");
                    } else if (val['type'] == "datepickerHourOnly") {
                        $(formElem).find(val['elementId']).flatpickr({
                            locale: "tr",
                            enableTime: true,
                            noCalendar: true,
                            dateFormat: "H:i",
                            time_24hr: true
                        }).setDate(data, false, "H:i");
                    } else if (val['type'] == "checkbox") {
                        $(formElem).find(val['elementId']).prop('checked', (data == 1 ? true : false))
                    } else if (val['type'] == "select") {

                        if (val['ajaxLoad']) {

                            $(formElem).find(val['elementId']).data('selectid', data);
                            $(formElem).find(val['elementId']).data('selectproccesid', ret[val['proccess-data']]);
                        } else {
                            $(formElem).find(val['elementId']).data('selectproccesid', ret[val['proccess-data']]);
                            if (val['control']) {
                                setTimeout(function () {
                                    $.each(data, function (index, value) {
                                        $(formElem).find(val['elementId']).find('option[value="' + value + '"]').prop("selected", true);
                                    });
                                    $(formElem).find(val['elementId']).trigger("change");

                                }, 1000)

                            } else {
                                $(formElem).find(val['elementId']).find('option[value="' + data + '"]').prop("selected", true);

                            }
                            $(formElem).find(val['elementId']).trigger("change");
                        }

                    } else if (val['type'] == "image") {
                        if (ret[val['dataName']]) {
                            $(val['elementId']).attr('src', "storage/" + ret[val['dataName']]);
                            $(formElem).find("form").prepend("<input type='hidden' name='last-" + val['dataName'] + "' value='" + data + "'>");
                        } else {
                            $(val['elementId']).attr('src', defaultImage);
                            $(formElem).find("form input[type='hidden'][name='last-" + val['dataName'] + "']").remove();
                        }
                    } else if (val['type'] == "datetime") {
                        if (data !== null) {

                            $(formElem).find(val['elementId']).val(data.replace(' ', 'T'));

                        }
                    } else {
                        $(formElem).find(val['elementId']).val(data)
                    }
                });
                if (formId != 0) {
                    if (formId == null) {
                        $(formElem).find("form").data("link", ret.editLink);
                    } else {

                        $(formId).data("link", ret.editLink);
                    }
                }
                $(formElem).modal('show');
            }
        });
        return ajaxRet;
    }


    $._dataDelete = function (id, link) {
        $.confirm({
            title: 'Sil',
            content: 'Silme işlemine devam etmek istiyor musunuz ?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                tryAgain: {
                    text: 'Sil',
                    btnClass: 'btn-red',
                    action: function () {
                        $.ajax({
                            method: "DELETE",
                            url: link,
                            data: {id: id, _token: $('meta[name="csrf-token"]').attr('content')},
                            dataType: "JSON",
                            success: function (ret) {
                                $.errorAlert(ret.messages);
                                $.dataTableReload();
                            },
                            error: function (ret) {
                                console.log(ret.messages);
                                $.errorAlert(ret.messages);
                            }
                        })
                    }
                },
                close: {
                    text: 'İptal',
                    action: function () {
                    }
                }
            }
        });
    }

    $.arrayToListText = function (array, message, stratTag = '<ol>', finishTag = '</ol>') {
        let html = stratTag;
        $.each(array, function (index, value) {
            if ($.isArray(value)) {
                $.each(value, function (index2, value2) {
                    html += "<li>" + value2 + "</li>";
                });
            } else {
                html += "<li>" + value + "</li>";
            }
        });
        html += finishTag;
        html += message;
        return html;
    }

    $.validateForm = function (elem, modal = 0) {

        let validate = $(elem).validate({
            ignore: []
        });
        if ($(elem).valid()) {
            $.ajaxUpdate(elem);
            if (modal == 0) {
                $('.modal').modal('hide');
            } else {
                $(modal).modal('hide');
            }
        }
        validate.focusInvalid();
    }

    $.ajaxUpdate = function (elem, valueEmpty = 1, alertStatus = true, reqType = 'POST', contentType = false, processData = false) {
        let data = new FormData($(elem)[0]),
            link = $(elem).data('link');
        $.ajax({
            url: link,
            data: data,
            dataType: "JSON",
            type: reqType,
            processData: processData,
            contentType: contentType,
            cache: false,
            success: function (ret) {
                if (ret.success) {
                    if (alertStatus) {
                        $.successAlert(ret.messages);
                    }
                    if (valueEmpty == 1) {
                        $(elem).trigger("reset");
                        $(elem).find('select').val(null).trigger("change");
                    }
                }

                if (!!$.dataTableReload) {
                    $.dataTableReload();

                }

                if (ret.data !== null && ret.data.profileImage !== null && ret.data.profileImage.length > 0) {
                    $(".profile-img").attr('src', ret.data.profileImage);
                }

            },
            error: function (errors) {
                errors = errors.responseJSON;
                let errorText = "";
                if (errors.errors && Object.keys(errors.errors).length > 0) {
                    errorText += $.arrayToListText(errors.errors, "<br> Lütfen yukarıdaki hataları giderip tekrardan deneyiniz.");
                } else {
                    errorText = _errors["ajax-error"];
                }
                $.errorAlert(errorText);
            }
        });
    }

    $.selectChangeData = function (link, elem, processItem, table, columnName, processColumn = 'name', category_id = 0) {

        $.post(link, {
            reqType: 'select-process',
            table: table,
            column: columnName,
            id: $(elem).val()
        }, function (ret) {
            $(processItem).html("");
            let id = $(elem).data('selectproccesid');
            $.each(ret.data, function (index, value) {
                let newOption = new Option(value[processColumn], value.id, (value.id == id ? true : false), (value.id == id ? true : false));
                $(processItem).append(newOption);
            });
        }, "JSON").always(function () {
            $(processItem).trigger('change');
        });

    }


    $(".date-picker").flatpickr({
        locale: "tr",
        dateFormat: "Y-m-d",
    });

    $(".date-picker-hour").flatpickr({
        locale: "tr",
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });


});
