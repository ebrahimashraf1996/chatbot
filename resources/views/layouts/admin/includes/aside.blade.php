<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all ">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="{{ route('admin.index') }}" class="navbar-brand">
            <!--Logo start-->
            <!--logo End-->

            <!--Logo start-->
            <div class="logo-main">
                <div class="logo-normal">
                    <img class="icon-35" src="{{setting('logo') ?? getDefaultImage()}}" alt="">
                </div>
                <div class="logo-mini">
                    <img class="icon-35" src="{{setting('logo') ?? getDefaultImage()}}" alt="">
                </div>
            </div>
            <!--logo End-->


            <h4 class="logo-title">{{ __('Project Name') }}</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div>
    </div>
    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            <!-- Sidebar Menu Start -->
            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="{{ route('admin.index') }}">
                        <i class="icon">
                            <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 class="icon-20">
                                <path opacity="0.4"
                                      d="M16.0756 2H19.4616C20.8639 2 22.0001 3.14585 22.0001 4.55996V7.97452C22.0001 9.38864 20.8639 10.5345 19.4616 10.5345H16.0756C14.6734 10.5345 13.5371 9.38864 13.5371 7.97452V4.55996C13.5371 3.14585 14.6734 2 16.0756 2Z"
                                      fill="currentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M4.53852 2H7.92449C9.32676 2 10.463 3.14585 10.463 4.55996V7.97452C10.463 9.38864 9.32676 10.5345 7.92449 10.5345H4.53852C3.13626 10.5345 2 9.38864 2 7.97452V4.55996C2 3.14585 3.13626 2 4.53852 2ZM4.53852 13.4655H7.92449C9.32676 13.4655 10.463 14.6114 10.463 16.0255V19.44C10.463 20.8532 9.32676 22 7.92449 22H4.53852C3.13626 22 2 20.8532 2 19.44V16.0255C2 14.6114 3.13626 13.4655 4.53852 13.4655ZM19.4615 13.4655H16.0755C14.6732 13.4655 13.537 14.6114 13.537 16.0255V19.44C13.537 20.8532 14.6732 22 16.0755 22H19.4615C20.8637 22 22 20.8532 22 19.44V16.0255C22 14.6114 20.8637 13.4655 19.4615 13.4655Z"
                                      fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Dashboard') }}</span>
                    </a>
                </li>

                {{--                Users --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#user-menu" role="button"
                       aria-expanded="{{ activeTab('admin.user', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.9488 14.54C8.49884 14.54 5.58789 15.1038 5.58789 17.2795C5.58789 19.4562 8.51765 20.0001 11.9488 20.0001C15.3988 20.0001 18.3098 19.4364 18.3098 17.2606C18.3098 15.084 15.38 14.54 11.9488 14.54Z" fill="currentColor"></path>
                                <path opacity="0.4" d="M11.949 12.467C14.2851 12.467 16.1583 10.5831 16.1583 8.23351C16.1583 5.88306 14.2851 4 11.949 4C9.61293 4 7.73975 5.88306 7.73975 8.23351C7.73975 10.5831 9.61293 12.467 11.949 12.467Z" fill="currentColor"></path>
                                <path opacity="0.4" d="M21.0881 9.21923C21.6925 6.84176 19.9205 4.70654 17.664 4.70654C17.4187 4.70654 17.1841 4.73356 16.9549 4.77949C16.9244 4.78669 16.8904 4.802 16.8725 4.82902C16.8519 4.86324 16.8671 4.90917 16.8895 4.93889C17.5673 5.89528 17.9568 7.0597 17.9568 8.30967C17.9568 9.50741 17.5996 10.6241 16.9728 11.5508C16.9083 11.6462 16.9656 11.775 17.0793 11.7948C17.2369 11.8227 17.3981 11.8371 17.5629 11.8416C19.2059 11.8849 20.6807 10.8213 21.0881 9.21923Z" fill="currentColor"></path>
                                <path d="M22.8094 14.817C22.5086 14.1722 21.7824 13.73 20.6783 13.513C20.1572 13.3851 18.747 13.205 17.4352 13.2293C17.4155 13.232 17.4048 13.2455 17.403 13.2545C17.4003 13.2671 17.4057 13.2887 17.4316 13.3022C18.0378 13.6039 20.3811 14.916 20.0865 17.6834C20.074 17.8032 20.1698 17.9068 20.2888 17.8888C20.8655 17.8059 22.3492 17.4853 22.8094 16.4866C23.0637 15.9589 23.0637 15.3456 22.8094 14.817Z" fill="currentColor"></path>
                                <path opacity="0.4" d="M7.04459 4.77973C6.81626 4.7329 6.58077 4.70679 6.33543 4.70679C4.07901 4.70679 2.30701 6.84201 2.9123 9.21947C3.31882 10.8216 4.79355 11.8851 6.43661 11.8419C6.60136 11.8374 6.76343 11.8221 6.92013 11.7951C7.03384 11.7753 7.09115 11.6465 7.02668 11.551C6.3999 10.6234 6.04263 9.50765 6.04263 8.30991C6.04263 7.05904 6.43303 5.89462 7.11085 4.93913C7.13234 4.90941 7.14845 4.86348 7.12696 4.82926C7.10906 4.80135 7.07593 4.78694 7.04459 4.77973Z" fill="currentColor"></path>
                                <path d="M3.32156 13.5127C2.21752 13.7297 1.49225 14.1719 1.19139 14.8167C0.936203 15.3453 0.936203 15.9586 1.19139 16.4872C1.65163 17.4851 3.13531 17.8066 3.71195 17.8885C3.83104 17.9065 3.92595 17.8038 3.91342 17.6832C3.61883 14.9167 5.9621 13.6046 6.56918 13.3029C6.59425 13.2885 6.59962 13.2677 6.59694 13.2542C6.59515 13.2452 6.5853 13.2317 6.5656 13.2299C5.25294 13.2047 3.84358 13.3848 3.32156 13.5127Z" fill="currentColor"></path>
                            </svg>

                        </i>
                        <span class="item-name">{{ __('Users') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.user', 'show', '') }}"
                        id="user-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.user.index', 'active', '') }}"
                               href="{{ route('admin.user.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                    </ul>
                </li>
                {{--                Prescription --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#prescription-menu" role="button"
                       aria-expanded="{{ activeTab('admin.prescription', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('Prescriptions') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.prescription', 'show', '') }}"
                        id="prescription-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.prescription.index', 'active', '') }}"
                               href="{{ route('admin.prescription.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                Orders --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#order-menu" role="button"
                       aria-expanded="{{ activeTab('admin.order', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('Orders') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.order', 'show', '') }}" id="order-menu"
                        data-bs-parent="#sidebar-menu">

                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.order.create', 'active', '') }}"
                               href="{{ route('admin.order.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Orders') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.order.index', 'active', '', 'status') }}"
                               href="{{ route('admin.order.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        @foreach(\App\Enums\Order\OrderStatusEnum::cases() as $order_status)
                            <li class="nav-item">
                                <a class="nav-link {{ activeTabWithParam('admin.order.index', 'status', $order_status->value, 'active', '') }}"
                                   href="{{ route('admin.order.index', ['status' => $order_status->value]) }}">
                                    <i class="icon">
                                        <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                             viewBox="0 0 24 24" fill="currentColor">
                                            <g>
                                                <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                            </g>
                                        </svg>
                                    </i>
                                    <span class="item-name {{ activeTabWithParam('admin.order.index', 'status', $order_status->value, '', ("text-" . $order_status->getColor())) }} "> {{ $order_status->getLabel() }} </span>
                                </a>
                            </li>
                        @endforeach

                    </ul>
                </li>

                {{--                Category --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#category-menu" role="button"
                       aria-expanded="{{ activeTab('admin.category', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('Categories') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.category', 'show', '') }}" id="category-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.category.index', 'active', '') }}"
                               href="{{ route('admin.category.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.category.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Category') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>


                {{--                SubCategory --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#sub_category-menu" role="button"
                       aria-expanded="{{ activeTab('admin.sub_category', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('SubCategories') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.sub_category', 'show', '') }}"
                        id="sub_category-menu" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.sub_category.index', 'active', '') }}"
                               href="{{ route('admin.sub_category.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.sub_category.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add SubCategory') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>


                {{--                SubSubCategory --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#sub_sub_category-menu" role="button"
                       aria-expanded="{{ activeTab('admin.sub_sub_category', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('SubSubCategories') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.sub_sub_category', 'show', '') }}"
                        id="sub_sub_category-menu" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.sub_sub_category.index', 'active', '') }}"
                               href="{{ route('admin.sub_sub_category.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.sub_sub_category.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add SubSubCategory') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>


                {{--                Brand --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#brand-menu" role="button"
                       aria-expanded="{{ activeTab('admin.brand', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('Brands') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.brand', 'show', '') }}" id="brand-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.brand.index', 'active', '') }}"
                               href="{{ route('admin.brand.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.brand.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Brand') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                Product --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#product-menu" role="button"
                       aria-expanded="{{ activeTab('admin.product', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('Products') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.product', 'show', '') }}" id="product-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.product.index', 'active', '') }}"
                               href="{{ route('admin.product.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.product.create', 'active', '') }}"
                               href="{{ route('admin.product.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Product') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                Bundles --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#bundle-menu" role="button"
                       aria-expanded="{{ activeTab('admin.bundle', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">

                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>


                        </i>
                        <span class="item-name">{{ __('Bundles') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.bundle', 'show', '') }}" id="bundle-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.bundle.index', 'active', '') }}"
                               href="{{ route('admin.bundle.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.bundle.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Bundle') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                Collection --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#collection-menu" role="button"
                       aria-expanded="{{ activeTab('admin.collection', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Collections') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.collection', 'show', '') }}" id="collection-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.collection.index', 'active', '') }}"
                               href="{{ route('admin.collection.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.collection.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Collection') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                Banners --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#banner-menu" role="button"
                       aria-expanded="{{ activeTab('admin.banner', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Banners') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.banner', 'show', '') }}" id="banner-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.banner.index', 'active', '') }}"
                               href="{{ route('admin.banner.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0);" onclick="getModalView(this)"
                               data-url="{{ route('admin.banner.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Banner') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                Location --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#location-menu" role="button"
                       aria-expanded="{{ inActiveTabs(['admin.country', 'admin.city', 'admin.state'], 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zM12 11.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                                    fill="currentColor"/>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Location') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ inActiveTabs(['admin.country', 'admin.city', 'admin.state'], 'show', '') }}"
                        id="location-menu" data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.country.index', 'active', '') }}"
                               href="{{ route('admin.country.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('Countries') }} </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.city.index', 'active', '') }}"
                               href="{{ route('admin.city.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('Cities') }} </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.state.index', 'active', '') }}"
                               href="{{ route('admin.state.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('States') }} </span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{--                Coupon --}}
                <li class="nav-item">
                    <a class="nav-link {{ activeTab('admin.coupon.index', 'active', '') }}"
                       href="{{ route('admin.coupon.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9 2C7.89543 2 7 2.89543 7 4V5H3C2.44772 5 2 5.44772 2 6V20C2 20.5523 2.44772 21 3 21H21C21.5523 21 22 20.5523 22 20V6C22 5.44772 21.5523 5 21 5H17V4C17 2.89543 16.1046 2 15 2H9ZM9 4H15V6H9V4ZM4 7H20V19H4V7ZM8 10V12H16V10H8Z"
                                    fill="currentColor"/>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Coupons') }}</span>
                    </a>
                </li>
                {{--                Offer --}}
                <li class="nav-item">
                    <a class="nav-link {{ activeTab('admin.offer.index', 'active', '') }}"
                       href="{{ route('admin.offer.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M19.0005 13.5005L12.0005 20.5005L5.00049 13.5005" stroke="currentColor"
                                      stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12.0005 3.50049V13.5005" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Offers') }}</span>
                    </a>
                </li>
                {{--                Article --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#article-menu" role="button"
                       aria-expanded="{{ activeTab('admin.article', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M16.191 2H7.81C4.77 2 3 3.78 3 6.83V17.16C3 20.26 4.77 22 7.81 22H16.191C19.28 22 21 20.26 21 17.16V6.83C21 3.78 19.28 2 16.191 2Z"
                                      fill="currentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M8.07996 6.6499V6.6599C7.64896 6.6599 7.29996 7.0099 7.29996 7.4399C7.29996 7.8699 7.64896 8.2199 8.07996 8.2199H11.069C11.5 8.2199 11.85 7.8699 11.85 7.4289C11.85 6.9999 11.5 6.6499 11.069 6.6499H8.07996ZM15.92 12.7399H8.07996C7.64896 12.7399 7.29996 12.3899 7.29996 11.9599C7.29996 11.5299 7.64896 11.1789 8.07996 11.1789H15.92C16.35 11.1789 16.7 11.5299 16.7 11.9599C16.7 12.3899 16.35 12.7399 15.92 12.7399ZM15.92 17.3099H8.07996C7.77996 17.3499 7.48996 17.1999 7.32996 16.9499C7.16996 16.6899 7.16996 16.3599 7.32996 16.1099C7.48996 15.8499 7.77996 15.7099 8.07996 15.7399H15.92C16.319 15.7799 16.62 16.1199 16.62 16.5299C16.62 16.9289 16.319 17.2699 15.92 17.3099Z"
                                      fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Articles') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.article', 'show', '') }}" id="article-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.article.index', 'active', '') }}"
                               href="{{ route('admin.article.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.article.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Article') }}</span>
                            </a>
                        </li>

                    </ul>
                </li>
                {{--                Branch --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#branch-menu" role="button"
                       aria-expanded="{{ activeTab('admin.branch', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Branches') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.branch', 'show', '') }}" id="branch-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.branch.index', 'active', '') }}"
                               href="{{ route('admin.branch.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('View All') }} </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.branch.create', 'active', '') }}"
                               href="{{ route('admin.branch.create') }}">
                                <i class="icon svg-icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name">{{ __('Add Branch') }}</span>
                            </a>
                        </li>


                    </ul>
                </li>


                {{--                Message --}}
                <li class="nav-item">
                    <a class="nav-link {{ activeTab('admin.message.index', 'active', '') }}"
                       href="{{ route('admin.message.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M17 20.5H7C4 20.5 2 19 2 15.5V8.5C2 5 4 3.5 7 3.5H17C20 3.5 22 5 22 8.5V15.5C22 19 20 20.5 17 20.5Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M17 9L13.87 11.5C12.84 12.32 11.15 12.32 10.12 11.5L7 9" stroke="currentColor"
                                      stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Messages') }}</span>
                    </a>
                </li>

                {{--                Subscription --}}
                <li class="nav-item">
                    <a class="nav-link {{ activeTab('admin.subscription.index', 'active', '') }}"
                       href="{{ route('admin.subscription.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M11.997 15.1746C7.684 15.1746 4 15.8546 4 18.5746C4 21.2956 7.661 21.9756 11.997 21.9756C16.31 21.9756 19.994 21.2956 19.994 18.5746C19.994 15.8546 16.334 15.1746 11.997 15.1746Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path opacity="0.4"
                                      d="M11.9971 12.5838C14.9351 12.5838 17.2891 10.2288 17.2891 7.29176C17.2891 4.35476 14.9351 1.99976 11.9971 1.99976C9.06008 1.99976 6.70508 4.35476 6.70508 7.29176C6.70508 10.2288 9.06008 12.5838 11.9971 12.5838Z"
                                      fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Subscriptions') }}</span>
                    </a>
                </li>

                {{--                Ticket --}}
                <li class="nav-item">
                    <a class="nav-link {{ activeTab('admin.ticket.index', 'active', '') }}"
                       href="{{ route('admin.ticket.index') }}">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.19 2H7.81C4.77 2 3 3.78 3 6.83V17.16C3 20.26 4.77 22 7.81 22H16.19C19.28 22 21 20.26 21 17.16V6.83C21 3.78 19.28 2 16.19 2Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M8.5 11H15.5" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M8.5 15H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Tickets') }}</span>
                    </a>
                </li>


                {{--                Settings --}}
                <li class="nav-item">
                    <a class="nav-link " data-bs-toggle="collapse" href="#setting-menu" role="button"
                       aria-expanded="{{ activeTab('admin.setting', 'true', 'false') }}"
                       aria-controls="horizontal-menu">
                        <i class="icon">
                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.4"
                                      d="M12.0865 22C11.9627 22 11.8388 21.9716 11.7271 21.9137L8.12599 20.0496C7.10415 19.5201 6.30481 18.9259 5.68063 18.2336C4.31449 16.7195 3.5544 14.776 3.54232 12.7599L3.50004 6.12426C3.495 5.35842 3.98931 4.67103 4.72826 4.41215L11.3405 2.10679C11.7331 1.96656 12.1711 1.9646 12.5707 2.09992L19.2081 4.32684C19.9511 4.57493 20.4535 5.25742 20.4575 6.02228L20.4998 12.6628C20.5129 14.676 19.779 16.6274 18.434 18.1581C17.8168 18.8602 17.0245 19.4632 16.0128 20.0025L12.4439 21.9088C12.3331 21.9686 12.2103 21.999 12.0865 22Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M11.3194 14.3209C11.1261 14.3219 10.9328 14.2523 10.7838 14.1091L8.86695 12.2656C8.57097 11.9793 8.56795 11.5145 8.86091 11.2262C9.15387 10.9369 9.63207 10.934 9.92906 11.2193L11.3083 12.5451L14.6758 9.22479C14.9698 8.93552 15.448 8.93258 15.744 9.21793C16.041 9.50426 16.044 9.97004 15.751 10.2574L11.8519 14.1022C11.7049 14.2474 11.5127 14.3199 11.3194 14.3209Z"
                                    fill="currentColor"></path>
                            </svg>
                        </i>
                        <span class="item-name">{{ __('Settings') }}</span>
                        <i class="right-icon">
                            <svg class="icon-15" xmlns="http://www.w3.org/2000/svg" width="18" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7"/>
                            </svg>
                        </i>
                    </a>
                    <ul class="sub-nav collapse {{ activeTab('admin.setting', 'show', '') }}" id="setting-menu"
                        data-bs-parent="#sidebar-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ activeTab('admin.setting.index', 'active', '') }}"
                               href="{{ route('admin.setting.index') }}">
                                <i class="icon">
                                    <svg class="icon-10" xmlns="http://www.w3.org/2000/svg" width="10"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <g>
                                            <circle cx="12" cy="12" r="8" fill="currentColor"></circle>
                                        </g>
                                    </svg>
                                </i>
                                <span class="item-name"> {{ __('System Settings') }} </span>
                            </a>
                        </li>

                    </ul>
                </li>

                {{--                <li class="nav-item"> --}}
                {{--                    <a class="nav-link  {{activeTab('admin.setting.index', 'active', '')}}" --}}
                {{--                       href="{{route('admin.setting.index')}}"> --}}
                {{--                        <i class="right-icon"> --}}
                {{--                            <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" --}}
                {{--                                 xmlns="http://www.w3.org/2000/svg"> --}}
                {{--                                <path --}}
                {{--                                    d="M12.0122 14.8299C10.4077 14.8299 9.10986 13.5799 9.10986 12.0099C9.10986 10.4399 10.4077 9.17993 12.0122 9.17993C13.6167 9.17993 14.8839 10.4399 14.8839 12.0099C14.8839 13.5799 13.6167 14.8299 12.0122 14.8299Z" --}}
                {{--                                    fill="currentColor"></path> --}}
                {{--                                <path opacity="0.4" --}}
                {{--                                      d="M21.2301 14.37C21.036 14.07 20.76 13.77 20.4023 13.58C20.1162 13.44 19.9322 13.21 19.7687 12.94C19.2475 12.08 19.5541 10.95 20.4228 10.44C21.4447 9.87 21.7718 8.6 21.179 7.61L20.4943 6.43C19.9118 5.44 18.6344 5.09 17.6226 5.67C16.7233 6.15 15.5685 5.83 15.0473 4.98C14.8838 4.7 14.7918 4.4 14.8122 4.1C14.8429 3.71 14.7203 3.34 14.5363 3.04C14.1582 2.42 13.4735 2 12.7172 2H11.2763C10.5302 2.02 9.84553 2.42 9.4674 3.04C9.27323 3.34 9.16081 3.71 9.18125 4.1C9.20169 4.4 9.10972 4.7 8.9462 4.98C8.425 5.83 7.27019 6.15 6.38109 5.67C5.35913 5.09 4.09191 5.44 3.49917 6.43L2.81446 7.61C2.23194 8.6 2.55897 9.87 3.57071 10.44C4.43937 10.95 4.74596 12.08 4.23498 12.94C4.06125 13.21 3.87729 13.44 3.59115 13.58C3.24368 13.77 2.93709 14.07 2.77358 14.37C2.39546 14.99 2.4159 15.77 2.79402 16.42L3.49917 17.62C3.87729 18.26 4.58245 18.66 5.31825 18.66C5.66572 18.66 6.0745 18.56 6.40153 18.36C6.65702 18.19 6.96361 18.13 7.30085 18.13C8.31259 18.13 9.16081 18.96 9.18125 19.95C9.18125 21.1 10.1215 22 11.3069 22H12.6968C13.872 22 14.8122 21.1 14.8122 19.95C14.8429 18.96 15.6911 18.13 16.7029 18.13C17.0299 18.13 17.3365 18.19 17.6022 18.36C17.9292 18.56 18.3278 18.66 18.6855 18.66C19.411 18.66 20.1162 18.26 20.4943 17.62L21.2097 16.42C21.5776 15.75 21.6083 14.99 21.2301 14.37Z" --}}
                {{--                                      fill="currentColor"></path> --}}
                {{--                            </svg> --}}
                {{--                        </i> --}}
                {{--                        <span class="item-name">{{__('Settings')}}</span> --}}

                {{--                    </a> --}}
                {{--                </li> --}}

            </ul>
            <!-- Sidebar Menu End -->
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside>
