<?php
ob_start();
include __DIR__ . '/../../init.php';
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Payment History</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th class="text-end">Amount (Rs.)</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>2023-03-01</td>
                            <td>Service Payment</td>
                            <td class="text-end">1,000.00</td>
                            <td>
                                <span class="badge bg-success">Paid</span>
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-primary">
                                    View Receipt
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>2023-03-01</td>
                            <td>Service Payment</td>
                            <td class="text-end">500.00</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-success">
                                    Make Payment
                                </a>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
include '../layout-dashboard.php';
?>
