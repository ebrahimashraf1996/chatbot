<div class="d-flex align-items-center list-action">
    <button type="button" onclick="getModalView(this)" data-url="{{route('admin.category.edit', $row->id)}}" class="btn btn-sm btn-icon btn-warning me-2">

        <span class="btn-inner">
            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M11.4925 2.78906H7.75349C4.67849 2.78906 2.75049 4.96606 2.75049 8.04806V16.3621C2.75049 19.4441 4.66949 21.6211 7.75349 21.6211H16.5775C19.6625 21.6211 21.5815 19.4441 21.5815 16.3621V12.3341"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M8.82812 10.921L16.3011 3.44799C17.2321 2.51799 18.7411 2.51799 19.6721 3.44799L20.8891 4.66499C21.8201 5.59599 21.8201 7.10599 20.8891 8.03599L13.3801 15.545C12.9731 15.952 12.4211 16.181 11.8451 16.181H8.09912L8.19312 12.401C8.20712 11.845 8.43412 11.315 8.82812 10.921Z"
                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M15.1655 4.60254L19.7315 9.16854" stroke="currentColor" stroke-width="1.5"
                      stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>

    </button>
    <button type="button"
            class="btn btn-sm btn-icon btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#deleteModal"
            data-id="{{ $row->id }}"
            data-url="{{route('admin.category.destroy', $row->id)}}"
            data-table-id="categories_table"
    >
        <span class="btn-inner">
            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                 stroke="currentColor">
                <path
                    d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M20.708 6.23975H3.35001" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"></path>
                <path
                    d="M17.1266 6.23975C17.1266 6.23975 16.6046 9.02675 16.4636 10.1138C16.3236 11.1998 15.6816 11.6358 15.1916 11.6358C14.7016 11.6358 14.0596 11.1998 13.9196 10.1138C13.7786 9.02675 13.2566 6.23975 13.2566 6.23975"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path
                    d="M9.708 6.23975C9.708 6.23975 9.186 9.02675 9.045 10.1138C8.905 11.1998 8.263 11.6358 7.773 11.6358C7.283 11.6358 6.641 11.1998 6.501 10.1138C6.36 9.02675 5.838 6.23975 5.838 6.23975"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>

    </button>

</div>
