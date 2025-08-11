<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

// Fetch orders with products and user info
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
$result = $conn->query($query);
$orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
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
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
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

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
        <h2 class="d-flex align-items-center text-primary fw-bold m-0">
            <span class="header-icon">📋</span> All Orders
        </h2>
        <div class="d-flex gap-2">
            <a href="admin.php" class="btn btn-outline-secondary btn-sm">← Dashboard</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <div class="orders-card p-3 bg-white">
        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <input type="text" id="searchInput" class="form-control w-auto" placeholder="Search by user or product" />
            <div class="d-flex align-items-center gap-2">
                <button id="prevPage" class="btn btn-outline-primary btn-sm" disabled>← Prev</button>
                <span id="pageInfo" class="fw-semibold"></span>
                <button id="nextPage" class="btn btn-outline-primary btn-sm" disabled>Next →</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="ordersTable">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="sortable" data-sort="number">Order ID</th>
                        <th scope="col" class="sortable" data-sort="string">User</th>
                        <th scope="col" style="min-width: 300px;">Products</th>
                        <th scope="col" class="sortable" data-sort="date">Order Time</th>
                        <th scope="col" class="sortable" data-sort="string">Status</th>
                        <th scope="col" style="width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody id="ordersBody">
                    <?php foreach ($orders as $row): ?>
                    <tr>
                        <td>
                            <a href="#" class="order-detail-link" data-order='<?= json_encode($row, JSON_HEX_APOS|JSON_HEX_QUOT) ?>'>
                                <?= $row['order_id'] ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td class="product-cell" title="<?= htmlspecialchars($row['products']) ?>">
                            <?= htmlspecialchars($row['products']) ?>
                        </td>
                        <td><?= date("d M Y, h:i A", strtotime($row['order_time'])) ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'pending' ? 'badge-pending' : 'badge-delivered' ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['status'] === 'pending'): ?>
                            <form method="POST" action="mark_delivered.php" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>" />
                                <button type="submit" class="btn btn-sm btn-success" title="Mark as Delivered">
                                    <i class="bi bi-check-lg"></i> Mark Delivered
                                </button>
                            </form>
                            <?php else: ?>
                            <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Delivered</span>
                            <?php endif; ?>
                        </td>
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
        pageInfo.textContent = `Page ${page} of ${Math.max(Math.ceil(filteredRows.length / pageSize), 1)}`;
        prevBtn.disabled = page <= 1;
        nextBtn.disabled = page >= Math.ceil(filteredRows.length / pageSize);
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
        if (currentPage < Math.ceil(filteredRows.length / pageSize)) {
            currentPage++;
            renderPage(currentPage);
        }
    });

    // Sorting
    const headers = document.querySelectorAll('th.sortable');
    let sortColumn = null;
    let sortDirection = 1;

    function compareValues(a, b, type) {
        if (type === 'number') return parseInt(a) - parseInt(b);
        if (type === 'date') return new Date(a) - new Date(b);
        if (type === 'string') return a.localeCompare(b);
        return 0;
    }

    headers.forEach((header, index) => {
        header.addEventListener('click', () => {
            const type = header.dataset.sort;
            sortDirection = (sortColumn === index) ? -sortDirection : 1;
            sortColumn = index;

            filteredRows.sort((rowA, rowB) => {
                const cellA = rowA.cells[index].textContent.trim();
                const cellB = rowB.cells[index].textContent.trim();
                return sortDirection * compareValues(cellA, cellB, type);
            });

            currentPage = 1;
            renderPage(currentPage);
        });
    });

    // Modal Handling for Order Details
    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
    const modalOrderId = document.getElementById('modalOrderId');
    const modalUsername = document.getElementById('modalUsername');
    const modalProducts = document.getElementById('modalProducts');
    const modalTotalAmount = document.getElementById('modalTotalAmount');
    const modalOrderTime = document.getElementById('modalOrderTime');
    const modalStatus = document.getElementById('modalStatus');

    ordersBody.addEventListener('click', e => {
        if (e.target.classList.contains('order-detail-link')) {
            e.preventDefault();
            const orderData = JSON.parse(e.target.getAttribute('data-order'));
            modalOrderId.textContent = orderData.order_id;
            modalUsername.textContent = orderData.username;
            modalProducts.textContent = orderData.products;
            modalTotalAmount.textContent = "BDT. " + Number(orderData.total_amount).toFixed(2);
            modalOrderTime.textContent = new Date(orderData.order_time).toLocaleString();
            modalStatus.textContent = orderData.status.charAt(0).toUpperCase() + orderData.status.slice(1);
            modal.show();
        }
    });

    // Initial render
    renderPage(currentPage);
</script>

</body>
</html>
<?php include "../includes/layout_footer.php"; ?>