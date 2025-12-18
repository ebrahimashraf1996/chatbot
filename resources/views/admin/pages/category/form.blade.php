<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="componentModalLabel">
            {{$method == 'PUT' ? __('Update Category') . " ($category->name)" : __('Create Category')}}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="ajax-form"
              data-events="refreshTable('categories_table')" data-files="category_cover">
            @csrf
            @if($method == 'PUT')
                @method('PUT')
                <input type="hidden" name="id" value="{{$category->id}}">
        @endif
        <!--begin::Input group-->
            <div class="fv-row mb-10">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12 mb-3">
                        <div class="row">
                            {{generateMultiLangField(__('Name'), 'name', 'category_name', $category, 'input', 'col-lg-12 col-12 mb-3')}}
                        </div>
                    </div>
                    <div class="col-lg-6 col-12 mb-3">
                        <div class="row">
                            <div class="col-lg-12 col-12 mb-3">
                                <label for="category_cover" class="form-label required">
                                    {{__('Cover')}}
                                </label>
                                <input type="file" class="file_pond" name="cover" id="category_cover"
                                       data-field-name="cover" accept="image/*">
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-12 mb-3 m-auto text-center">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        {{$method == 'PUT' ? __('Update') : __('Save')}}
                    </button>

                </div>
            </div>
        </form>
    </div>
</div>

<script>
    window.filePondFieldNames = {
        'category_cover': 'cover',
    };

    $(document).ready(function () {
        FilePond.registerPlugin(FilePondPluginImagePreview);

        FilePond.create(document.querySelector('#category_cover'), {
            allowMultiple: false,
            instantUpload: false,
            allowReplace: true,
            allowRevert: false,
            acceptedFileTypes: ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'],
            fileValidateTypeLabelExpectedTypesMap: {
                'image/png': '.png',
                'image/jpeg': '.jpg',
                'image/jpg': '.jpg',
                'image/gif': '.gif'
            },
            server: {
                load: (source, load, error, progress, abort, headers) => {
                    fetch(source).then(res => res.blob()).then(blob => {
                        blob.is_existing_file = true;
                        load(blob);
                    }).catch(error);
                }
            },
            @if ($method == 'PUT' && $category->getImage())
            files: [{
                source: '{{ $category->getImage() }}',
                options: {
                    type: 'local'
                }
            }]
            @endif
        });

        $('#category_cover').attr('data-field-name', 'cover');

    });

</script>
