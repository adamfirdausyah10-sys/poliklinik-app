<x-layouts.app :title="'Dashboard Dokter'">
    <div class="row">
        <div class="col-12">
            <h1>Dashboard Dokter</h1>
            <p>Selamat datang, {{ auth()->user()->nama }} (Dokter).</p>
        </div>
    </div>
</x-layouts.app>
