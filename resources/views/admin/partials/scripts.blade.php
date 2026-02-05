<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="{{asset('admin-assets')}}/assets/vendor/libs/jquery/jquery.js"></script>
<script src="{{asset('admin-assets')}}/assets/vendor/libs/popper/popper.js"></script>
<script src="{{asset('admin-assets')}}/assets/vendor/js/bootstrap.js"></script>
<script src="{{asset('admin-assets')}}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<script src="{{asset('admin-assets')}}/assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="{{asset('admin-assets')}}/assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="{{asset('admin-assets')}}/assets/js/main.js"></script>

<!-- Page JS -->
<script src="{{asset('admin-assets')}}/assets/js/dashboards-analytics.js"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        Livewire.hook('morph.updated', (el, component) => {
            const mySuccessAlert = document.querySelector('.my-success-alert');
            if(mySuccessAlert){
                setTimeout(() => {
                    mySuccessAlert.style.display = 'none';
                }, 500);
            }
        });
    });

    window.addEventListener('createModelToggle', event => {
        $('#createModel').modal('toggle');
    });

    window.addEventListener('updateModelToggle', event => {
        $('#editModel').modal('toggle');
    });

    window.addEventListener('deleteModelToggle', event => {
        $('#deleteModel').modal('toggle');
    });

    window.addEventListener('showModelToggle', event => {
        $('#showModel').modal('toggle');
    });
    
</script>