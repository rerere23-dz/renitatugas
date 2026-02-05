<x-app-layout>

<x-slot name="title">
    Dashboard
</x-slot>

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Dashboard</h5>
    </div>

    <div class="card-body">

        <div class="row g-3">

            <!-- Total Division -->
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h6>Total Division</h6>
                        <h3>{{ $divisionCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total Inventory -->
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h6>Total Inventory</h6>
                        <h3>{{ $inventoryCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Borrowing -->
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h6>Barang Dipinjam</h6>
                        <h3>{{ $borrowingCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Returned -->
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h6>Sudah Dikembalikan</h6>
                        <h3>{{ $returnedCount }}</h3>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

</x-app-layout>
