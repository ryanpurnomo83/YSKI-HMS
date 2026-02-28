<?php

use Livewire\Component;

new class extends Component
{

};
?>

<div>
    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <h1 class="h3 mb-0">Master Data Barang</h1>
            </div>
        </div>

        <!-- Table Section -->
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Kategori</th>
                                <th>Nama</th>
                                <th>Merk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>BRG001</td>
                                <td>Elektronik</td>
                                <td>Laptop</td>
                                <td>Lenovo</td>
                            </tr>
                            <tr>
                                <td>BRG002</td>
                                <td>ATK</td>
                                <td>Pulpen</td>
                                <td>Standard</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-center">
                                    Total Data: 2
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>