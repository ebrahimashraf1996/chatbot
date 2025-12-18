<!-- Library Bundle Script -->
<script src="{{ asset('dashboard/assets/js/core/libs.min.js') }}"></script>

<!-- External Library Bundle Script -->
<script src="{{ asset('dashboard/assets/js/core/external.min.js') }}"></script>

<!-- Widgetchart Script -->
<script src="{{ asset('dashboard/assets/js/charts/widgetcharts.js') }}"></script>

<!-- mapchart Script -->
<script src="{{ asset('dashboard/assets/js/charts/vectore-chart.js') }}"></script>
<script src="{{ asset('dashboard/assets/js/charts/dashboard.js') }}"></script>

<!-- fslightbox Script -->
<script src="{{ asset('dashboard/assets/js/plugins/fslightbox.js') }}"></script>

<!-- Settings Script -->
<script src="{{ asset('dashboard/assets/js/plugins/setting.js') }}"></script>

<!-- Slider-tab Script -->
<script src="{{ asset('dashboard/assets/js/plugins/slider-tabs.js') }}"></script>

<!-- Form Wizard Script -->
<script src="{{ asset('dashboard/assets/js/plugins/form-wizard.js') }}"></script>

<!-- AOS Animation Plugin-->

<!-- App Script -->
<script src="{{ asset('dashboard/assets/js/hope-ui.js') }}" defer></script>

<script src="{{ asset('dashboard/assets/js/toastr.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js" --}}
{{--        integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g==" --}}
{{--        crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>


<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>


{{-- CKEditor  --}}
<script src="//cdn.ckeditor.com/4.17.1/full/ckeditor.js"></script>

@include('layouts.admin.scripts.custom')

@include('layouts.admin.includes.toastr')

@include('layouts.admin.includes.mini_editor')

