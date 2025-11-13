<x-layouts.app :title="'Dashboard Pasien'">
    <div class="row">
        <div class="col-12">
            <h1>Dashboard Pasien</h1>
            <p>Selamat datang, {{ auth()->user()->nama }} (Pasien).</p>
        </div>
    </div>
</x-layouts.app>
