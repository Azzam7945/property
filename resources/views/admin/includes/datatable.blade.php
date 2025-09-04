    <!-- DATA TABLES CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css') }}">

    <link rel="stylesheet" href="{{ asset('build/assets/cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css') }}">


  <!-- DATATABLES CDN JS -->
  <script src="{{ asset('build/assets/cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{ asset('build/assets/cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js')}}"></script>
  <script src="{{ asset('build/assets/cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js')}}"></script>

  <!-- INTERNAL DATATABLES JS -->
  <link rel="modulepreload" href="{{ asset('build/assets/datatables-52162115.js') }}" />

  <script type="module" src="{{ asset('build/assets/datatables-52162115.js') }}"></script>
  <script>
      $(document).ready(function() {
          $('#DataTable').dataTable({
              @if(app()-> getLocale() == 'ar')
              language: {
                  url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
              }
              @endif

          });
      });

  </script>

