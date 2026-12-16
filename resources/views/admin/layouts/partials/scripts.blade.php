{{-- jQuery --}}
<script src="{{ asset('admin/assets/js/jquery.min.js') }}"></script>

{{-- Bootstrap --}}
<script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>

{{-- Plugins --}}
<script src="{{ asset('admin/assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin/assets/plugins/datatables/simple-datatables.js') }}"></script>

{{-- Sweet Alert --}}
<script src="{{ asset('admin/assets/plugins/sweet-alert2/sweetalert2.min.js') }}"></script>

{{-- App Javascript --}}
<script src="{{ asset('admin/assets/js/app.js') }}"></script>

{{-- Data Grafik Dashboard --}}
<script>
    window.eventData = @json($eventData ?? []);
    window.registrationData = @json($registrationData ?? []);
    window.participantData = @json($participantData ?? []);
    window.revenueMonthlyData = @json($revenueMonthlyData ?? []);
    window.attendanceData = @json($attendanceData ?? []);

    window.revenueLabels = @json($revenueLabels ?? []);
    window.revenueData = @json($revenueData ?? []);
    window.chartLabels = @json($labels ?? []);
</script>

{{-- Dashboard Analytics --}}
<script src="{{ asset('admin/assets/pages/analytics-index.init.js') }}"></script>
