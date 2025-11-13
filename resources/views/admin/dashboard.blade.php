<x-layouts.app :title="'Dashboard Admin'">
    <div class="row">
        <div class="col-12">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, {{ auth()->user()->nama }} (Admin).</p>
        </div>
    </div>
</x-layouts.app>
