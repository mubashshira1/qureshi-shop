<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

include "../includes/layout.php";

// Prepared statement for fetching orders (no inputs now but good for practice)
$query = "
    SELECT 
        o.id AS order_id,
        u.username,
        GROUP_CONCAT(CONCAT(p.name, ' (x', oi.quantity, ')') SEPARATOR ', ') AS products,
        o.order_time,
        o.status,
        o.total_amount
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    GROUP BY o.id, u.username, o.order_time, o.status, o.total_amount
    ORDER BY o.order_time DESC
";

$stmt = $conn->prepare($query);
$orders = [];

if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        $orders = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        $errorMsg = "Failed to fetch orders: " . $conn->error;
    }
    $stmt->close();
} else {
    $errorMsg = "Failed to prepare statement: " . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>All Orders - Admin Panel</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

<style>
    body {
        padding-top: 70px;
        background-color: #f8f9fa;
    }
    .product-cell {
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: help;
    }
    .badge-pending {
        background-color: #ffc107;
        color: #212529;
    }
    .badge-delivered {
        background-color: #198754;
    }
    .orders-card {
        box-shadow: 0 0.15rem 1.75rem rgba(58,59,69,.15);
        border-radius: 0.5rem;
    }
    .header-icon {
        font-size: 1.6rem;
        margin-right: 0.5rem;
    }
    th.sortable {
        cursor: pointer;
        user-select: none;
        position: relative;
    }
    th.sortable::after {
        content: ' ⇅';
        font-size: 0.8em;
        color: #6c757d;
        margin-left: 4px;
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
    }
    .table-hover tbody tr:hover {
        background-color: #e9f5ff;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" role="navigation" aria-label="Main navigation">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Qureshi Shop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <!-- You can add nav items here -->
        </div>
    </div>
</nav>

<div class="container py-5" role="main">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
        <h2 class="d-flex align-items-center text-primary fw-bold m-0">
            <span class="header-icon" aria-hidden="true">📋</span> All Orders
        </h2>
        <div class="d-flex gap-2">
            <a href="admin.php" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger" role="alert" aria-live="assertive">
            <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($errorMsg) ?>
        </div>
    <?php endif; ?>

    <div class="orders-card p-3 bg-white" tabindex="0" aria-label="Orders table container">
        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <input type="search" id="searchInput" class="form-control w-auto" placeholder="Search by user or product" aria-label="Search orders by user or product" />
            <div class="d-flex align-items-center gap-2">
                <button id="prevPage" class="btn btn-outline-primary btn-sm" disabled aria-label="Previous page">← Prev</button>
                <span id="pageInfo" class="fw-semibold" aria-live="polite" aria-atomic="true"></span>
                <button id="nextPage" class="btn btn-outline-primary btn-sm" disabled aria-label="Next page">Next →</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="ordersTable" aria-describedby="pageInfo" role="grid">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="sortable" data-sort="number" tabindex="0" role="columnheader" aria-sort="none">Order ID</th>
                        <th scope="col" class="sortable" data-sort="string" tabindex="0" role="columnheader" aria-sort="none">User</th>
                        <th scope="col" style="min-width: 300px;">Products</th>
                        <th scope="col" class="sortable" data-sort="date" tabindex="0" role="columnheader" aria-sort="none">Order Time</th>
                        <th scope="col" class="sortable" data-sort="string" tabindex="0" role="columnheader" aria-sort="none">Status</th>
                        <!--<th scope="col" style="width: 140px;">Action</th>-->
                    </tr>
                </thead>
                <tbody id="ordersBody">
                    <?php foreach ($orders as $row): ?>
                    <tr>
                        <td>
                            <a href="#" class="order-detail-link" data-order='<?= json_encode($row, JSON_HEX_APOS|JSON_HEX_QUOT) ?>' aria-label="View details for order <?= htmlspecialchars($row['order_id']) ?>">
                                <?= $row['order_id'] ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td class="product-cell" title="<?= htmlspecialchars($row['products']) ?>" data-bs-toggle="tooltip" data-bs-placement="top">
                            <?= htmlspecialchars($row['products']) ?>
                        </td>
                        <td><?= date("d M Y, h:i A", strtotime($row['order_time'])) ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'pending' ? 'badge-pending' : 'badge-delivered' ?>" aria-label="Order status: <?= htmlspecialchars(ucfirst($row['status'])) ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                       <!-- <td>
                            <?php if ($row['status'] === 'pending'): ?>
                            <form method="POST" action="mark_delivered.php" class="d-inline" aria-label="Mark order <?= htmlspecialchars($row['order_id']) ?> as delivered">
                                <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>" />
                                <button type="submit" class="btn btn-sm btn-success" title="Mark as Delivered">
                                    <i class="bi bi-check-lg"></i> Mark Delivered
                                </button>
                            </form>
                            <?php else: ?>
                            <span class="text-success fw-bold"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Delivered</span>
                            <?php endif; ?>
                        </td>-->
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for Order Details -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="orderModalLabel">Order Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Order ID:</dt>
          <dd class="col-sm-8" id="modalOrderId"></dd>

          <dt class="col-sm-4">User:</dt>
          <dd class="col-sm-8" id="modalUsername"></dd>

          <dt class="col-sm-4">Products:</dt>
          <dd class="col-sm-8" id="modalProducts"></dd>

          <dt class="col-sm-4">Total Amount:</dt>
          <dd class="col-sm-8" id="modalTotalAmount"></dd>

          <dt class="col-sm-4">Order Time:</dt>
          <dd class="col-sm-8" id="modalOrderTime"></dd>

          <dt class="col-sm-4">Status:</dt>
          <dd class="col-sm-8" id="modalStatus"></dd>
        </dl>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')];
    tooltipTriggerList.forEach(tooltipTriggerEl => {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Table Search & Pagination Setup
    const searchInput = document.getElementById('searchInput');
    const ordersBody = document.getElementById('ordersBody');
    let rows = Array.from(ordersBody.querySelectorAll('tr'));

    const pageSize = 8;
    let currentPage = 1;
    let filteredRows = rows;

    // Pagination buttons & info
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageInfo = document.getElementById('pageInfo');

    function renderPage(page) {
        const start = (page - 1) * pageSize;
        const end = start + pageSize;
        ordersBody.innerHTML = '';
        filteredRows.slice(start, end).forEach(row => ordersBody.appendChild(row));
        const totalPages = Math.max(Math.ceil(filteredRows.length / pageSize), 1);
        pageInfo.textContent = `Page ${page} of ${totalPages}`;
        prevBtn.disabled = page <= 1;
        nextBtn.disabled = page >= totalPages;
    }

    function filterRows() {
        const term = searchInput.value.trim().toLowerCase();
        filteredRows = rows.filter(row => {
            const user = row.cells[1].textContent.toLowerCase();
            const products = row.cells[2].textContent.toLowerCase();
            return user.includes(term) || products.includes(term);
        });
        currentPage = 1;
        renderPage(currentPage);
    }

    searchInput.addEventListener('input', filterRows);

    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderPage(currentPage);
        }
    });

    nextBtn.addEventListener('click', () => {
        const totalPages = Math.max(Math.ceil(filteredRows.length / pageSize), 1);
        if (currentPage < totalPages) {
            currentPage++;
            renderPage(currentPage);
        }
    });

    // Initial render
    filterRows();

    // Sorting Setup
    const headers = document.querySelectorAll('th.sortable');
    let sortDirection = {};

    headers.forEach(header => {
        header.addEventListener('click', () => {
            const type = header.getAttribute('data-sort');
            const index = [...header.parentNode.children].indexOf(header);
            const currentSort = sortDirection[index] || 'asc';
            const newSort = currentSort === 'asc' ? 'desc' : 'asc';
            sortDirection = {}; // reset all
            sortDirection[index] = newSort;

            rows.sort((a, b) => {
                let aText = a.cells[index].textContent.trim();
                let bText = b.cells[index].textContent.trim();

                if (type === 'number') {
                    aText = parseInt(aText, 10);
                    bText = parseInt(bText, 10);
                } else if (type === 'date') {
                    aText = new Date(aText);
                    bText = new Date(bText);
                } else {
                    aText = aText.toLowerCase();
                    bText = bText.toLowerCase();
                }

                if (aText < bText) return newSort === 'asc' ? -1 : 1;
                if (aText > bText) return newSort === 'asc' ? 1 : -1;
                return 0;
            });

            // Update aria-sort attributes
            headers.forEach((h, i) => {
                h.setAttribute('aria-sort', i === index ? (newSort === 'asc' ? 'ascending' : 'descending') : 'none');
            });

            filterRows(); // Re-apply filter and render
        });

        // Keyboard support for sorting (Enter and Space keys)
        header.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                header.click();
            }
        });
    });

    // Modal Setup for order details
    const orderModal = new bootstrap.Modal(document.getElementById('orderModal'));
    const modalOrderId = document.getElementById('modalOrderId');
    const modalUsername = document.getElementById('modalUsername');
    const modalProducts = document.getElementById('modalProducts');
    const modalTotalAmount = document.getElementById('modalTotalAmount');
    const modalOrderTime = document.getElementById('modalOrderTime');
    const modalStatus = document.getElementById('modalStatus');

    document.querySelectorAll('.order-detail-link').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            const data = JSON.parse(link.getAttribute('data-order'));
            modalOrderId.textContent = data.order_id;
            modalUsername.textContent = data.username;
            modalProducts.textContent = data.products;
            modalTotalAmount.textContent = `$${parseFloat(data.total_amount).toFixed(2)}`;
            const formattedTime = new Date(data.order_time).toLocaleString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
            });
            modalOrderTime.textContent = formattedTime;
            modalStatus.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
            orderModal.show();
        });
    });
});
</script>
</body>
</html>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>