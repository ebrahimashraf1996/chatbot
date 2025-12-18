<!--begin::Modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{__('Confirm Delete')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="fs-7 text-danger mb-0" id="alert_message">

                </p>
            </div>
            <div class="modal-footer d-block">
                <form id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <div class="row">
                        <div class="col-lg-6 col-6">
                            <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">{{__('Close')}}</button>
                        </div>
                        <div class="col-lg-6 col-6">
                            <button type="submit" class="btn btn-danger w-100">{{__('Delete')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->

