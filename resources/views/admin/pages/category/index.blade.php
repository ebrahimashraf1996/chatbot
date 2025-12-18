@extends('layouts.admin.admin-main')

@push('title', __('Main Categories'))

@push('css')

@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">{{__('All Main Categories')}}</h4>
                    </div>
                    <div>
                        <a class="btn btn-sm btn-info" href="javascript:void(0);" onclick="getModalView(this)"
                           data-url="{{route('admin.category.create')}}">
                            <svg class="icon-20 me-1" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 aria-hidden="true" focusable="false">
                                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round" fill="none"/>
                            </svg>
                            {{__('Add Category')}}

                        </a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="categories_table" class="table table-striped">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('Cover')}}</th>
                                <th>{{__('Name')}} {{__('methods.in en')}}</th>
                                <th>{{__('Name')}} {{__('methods.in ar')}}</th>
                                <th>{{__('Products Count')}}</th>
                                <th style="min-width: 130px;">{{__('Status')}}</th>
                                <th style="min-width: 130px;">{{__('Home Featured')}}</th>
                                <th>{{__('Create Date')}}</th>
                                <th>{{__('Actions')}}</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')

    <script>

        let columns = [
            {data: 'id', name: 'id'},
            {data: 'cover', name: 'cover'},
            {data: 'name_en', name: 'name_en'},
            {data: 'name_ar', name: 'name_ar'},
            {data: 'products_count', name: 'products_count'},
            {data: 'status', name: 'status'},
            {data: 'is_featured', name: 'is_featured'},
            {data: 'created_at', name: 'created_at'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ];

        initTable("categories_table", "{{ route('admin.category.data') }}", '{{app()->getLocale()}}', columns);


    </script>

@endpush
