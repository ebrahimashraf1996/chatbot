<script>
    function getModalView(btn) {
        showLoader();

        let current_btn = $(btn);
        let url = current_btn.attr('data-url');
        let modal_component = $("#modal_component");
        let modal_component_dialog = $("#modal_component_dialog");

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                if (response.success) {
                    modal_component_dialog.html(response.data);
                    modal_component.modal('show');
                } else {
                    modal_component_dialog.empty();
                    modal_component.modal('hide');
                }
                hideLoader();
            },
            error: function (xhr) {
                modal_component_dialog.empty();
                modal_component.modal('hide');
                hideLoader();
            }
        });
    }


    $(document).ready(function () {
        $(".tel_input").each(function () {
            initPhoneInp(this);
        });

    });

    $(document).on('submit', '.ajax-form', function (e) {
        e.preventDefault();
        showLoader();

        let form = $(this);

        // Handel Phone Inputs
        let isValid = true;

        form.find("input.phone_code, input.phone_number").remove();

        let telInputs = form.find(".tel_input");

        if (telInputs.length > 0) {

            telInputs.each(function () {
                let telInput = $(this);
                let phone_code_name = telInput.attr('data-phone-code-name');
                let phone_number_name = telInput.attr('data-phone-number-name');
                let iti = window.intlTelInputGlobals.getInstance(telInput[0]);
                let value = telInput.val().trim();


                if (value !== '') {
                    if (!iti.isValidNumber()) {
                        toastr.error(telInput.attr("data-validation-message"));
                        isValid = false;
                        hideLoader();
                        return false;
                    }

                    let phoneCode = iti.getSelectedCountryData().dialCode;
                    let phoneNumber = iti.getNumber().replace("+" + phoneCode, "").trim();

                    form.append(
                        `<input type="hidden" class="phone_code" name="${phone_code_name}" value="${phoneCode}">`
                    );
                    form.append(
                        `<input type="hidden" class="phone_number" name="${phone_number_name}" value="${phoneNumber}">`
                    );

                } else {
                    if (telInput.hasClass('required_tel')) {
                        toastr.error(telInput.attr("data-empty-validation-message"));
                        isValid = false;
                        hideLoader();
                        return false;
                    } else {
                        form.append(
                            `<input type="hidden" class="phone_code" name="${phone_code_name}" value="">`
                        );
                        form.append(
                            `<input type="hidden" class="phone_number" name="${phone_number_name}" value="">`
                        );
                    }
                }
            });
        }

        if (!isValid) {
            return false;
        }

        let formData = new FormData(form[0]);

        let filesAttr = form.attr('data-files');
        let filesArray = filesAttr ? filesAttr.split(',') : [];

        if (filesArray.length > 0) {

            $.each(filesArray, function (index, id) {
                id = id.trim();

                let inputFile = $("#" + id);

                if (!inputFile.length) {
                    return true;
                }
                let fileName = inputFile.attr('data-field-name') ||
                    inputFile.data('field-name') ||
                    (window.filePondFieldNames && window.filePondFieldNames[id]);

                if (!fileName) {

                    return true;
                }

                formData.delete(fileName);

                const pondElement = inputFile[0];
                if (pondElement && typeof FilePond !== 'undefined') {
                    const pond = FilePond.find(pondElement);

                    if (!pond) {
                        return true;
                    }


                    const files = pond.getFiles();

                    if (files.length === 0) {
                        return true;
                    }

                    const allowMultiple = pond.allowMultiple;

                    files.forEach((fileItem, fileIndex) => {
                        // Check if file is existing (origin === 3 means LOCAL/Server file)
                        if (fileItem.origin === 3) {
                            return;
                        }

                        if (allowMultiple) {
                            formData.append(fileName, fileItem.file);
                        } else {
                            const fieldName = fileName.replace('[]', '');
                            formData.append(fieldName, fileItem.file);
                        }
                    });
                } else {
                    console.error('❌ FilePond not available or element not found');
                }
            });
        }


        $.ajax({
            url: form.attr("action"),
            method: form.attr("method"),
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                hideLoader();
                if (response.success) {

                    let eventsString = form.attr('data-events');
                    if (eventsString) {
                        let events = eventsString.split(',').map(e => e.trim());

                        events.forEach(eventCode => {
                            try {
                                new Function(eventCode)();
                            } catch (e) {
                                console.error("Error in event:", eventCode, e);
                            }
                        });
                    }


                    toastr.success(response.message);
                    form.closest(".modal").modal("hide");

                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                hideLoader();
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    let errorEventsString = form.attr('data-error-events');
                    if (errorEventsString) {
                        let errorEvents = errorEventsString.split(',').map(e => e.trim());

                        errorEvents.forEach(eventCode => {
                            try {
                                new Function(eventCode)();
                            } catch (e) {
                                console.error("Error in event:", eventCode, e);
                            }
                        });
                    }

                    toastr.error(xhr.responseJSON.message);
                }
            }

        });
    });

    function reloadPage() {
        location.reload();
    }

    function redirectTo(url) {
        window.location.href = url;
    }

    function resetTable(id) {
        if (id !== "") {
            $('#' + id).DataTable().ajax.reload(null, false);
        }
    }

    function resetAttachmentsInput() {
        $('#attachment_file').val('');
    }

    function resetInputs(class_or_id) {
        $(class_or_id).val('');
    }

    function refreshTable(id) {
        if (id !== "") {
            $('#' + id).DataTable().ajax.reload(null, false);
        }
    }

    function validateTypingPhone(inp) {
        $(inp).val($(inp).val().replace(/[^0-9]/g, ''));
    }

    function initPhoneInp(inp) {
        window.intlTelInput(inp, {
            initialCountry: "eg",
            preferredCountries: ["eg", "sa", "ae", "us"],
            separateDialCode: true,
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
        });
    }

    function initTable(table_id, url, lang, columns = [], dom = 'lfrtip') {
        $(function () {
            $("#" + table_id).DataTable({
                processing: true,
                serverSide: true,
                ajax: url,
                columns: columns,
                language: {
                    url: lang === "ar" ?
                        "//cdn.datatables.net/plug-ins/1.13.5/i18n/ar.json" :
                        "//cdn.datatables.net/plug-ins/1.13.5/i18n/en-GB.json"
                },
                order: [
                    [0, 'desc']
                ],
                dom: dom,
                initComplete: function () {

                }

            });
        });
    }

    $(document).ready(function () {
        let deleteId;
        let deleteUrl;
        let tableId;
        let alertMessage;
        let alert_message = $("#alert_message");

        $('#deleteModal').on('show.bs.modal', function (event) {
            let button = $(event.relatedTarget);
            deleteId = button.data('id');
            deleteUrl = button.data('url');
            tableId = button.data('table-id');
            alertMessage = button.data('message') ??
                "{{ __('Are You Sure You Want To Delete This Item') }}";
            alert_message.empty();
            alert_message.html(alertMessage);


            console.log(tableId);
        });

        $('#deleteForm').submit(function (e) {
            e.preventDefault();
            showLoader();
            $.ajax({
                url: deleteUrl,
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    hideLoader();
                    if (response.success) {
                        $('#deleteModal').modal('hide');
                        refreshTable(tableId);
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }

                },
                error: function () {
                    hideLoader();
                    toastr.error("{{ __('Some Error Happened .. Try Again Later') }}");
                }
            });
        });
    });


    function showLoader() {
        $('#loading-overlay').css('display', 'flex');
    }

    function hideLoader() {
        $('#loading-overlay').css('display', 'none');
    }


    function setupSelectByClass(class_name, can_delete) {
        if ($("." + class_name).length) {
            return new TomSelect("." + class_name, {
                onDelete: function (values) {
                    return can_delete;
                }
            });
        }
    }
    function setupSelect(id, can_delete) {
        if ($("#" + id).length) {
            return new TomSelect("#" + id, {
                onDelete: function (values) {
                    return can_delete;
                }
            });
        }
    }

    function destroyTom(selectField) {
        if (selectField[0].tomselect) {
            selectField[0].tomselect.destroy();
        }
    }

    function refreshOptions(selectField) {
        selectField.attr('disabled', false);
        setupSelect(selectField.attr('id'), true);
    }

    function generateSubSelectOptions(currentSelect, refreshedSelectId, url, triggeredEvents) {
        showLoader();

        let refreshedSelect = $("#" + refreshedSelectId);
        let currentSelectElement = $(currentSelect);
        let currentValue = currentSelectElement.val();

        destroyTom(refreshedSelect);

        if (currentValue !== "") {
            $.ajax({
                url: url,
                method: "GET",
                data: {
                    id: currentValue,
                },
                success: function (response) {
                    hideLoader();
                    if (response.success) {
                        toastr.success(response.message);

                        refreshedSelect.find("option[value!='']").remove();

                        console.log(response.data);

                        refreshedSelect.append(response.data);

                        refreshOptions(refreshedSelect);

                        $(document).trigger(triggeredEvents);
                    } else {
                        toastr.error(response.message);
                        refreshedSelect.find("option[value!='']").remove();

                        refreshOptions(refreshedSelect);

                    }

                },
                error: function (xhr) {
                    hideLoader();
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            toastr.error(value[0]);
                        });
                    } else {
                        toastr.error(xhr.message);
                    }

                    refreshedSelect.find("option[value!='']").remove();

                    refreshOptions(refreshedSelect);

                }

            });
        } else {
            hideLoader();

            refreshedSelect.find("option[value!='']").remove();

            refreshOptions(refreshedSelect);

        }
    }

    function generateUniqueCode(id) {
        let code = Math.random().toString(36).substring(2, 10).toUpperCase();
        let target_input = $("#" + id);
        if (target_input.length > 0) {
            target_input.val(code);
        }
    }

</script>
