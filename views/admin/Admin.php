<link rel="stylesheet" href="public/css/admin.css">
<script src="public/js/admin.js" defer></script>

<main class="admin-page">
    <div id="admin-overview">
        <section class="admin-welcome">
            <div>
                <p class="admin-eyebrow">OpenTable · Administration</p>
                <h1>Admin dashboard</h1>
                <p class="admin-intro">Manage the restaurant’s menu and keep track of the work happening on your site.</p>
            </div>
            <a class="admin-primary-link" href="index.php?controller=product&action=index">View the menu <span aria-hidden="true">→</span></a>
        </section>

        <section class="admin-summary" aria-label="Site overview">
            <article class="admin-summary-card">
                <span class="admin-summary-label">Products</span>
                <strong id="productsCounter">—</strong>
                <span class="admin-summary-note">Count will appear when connected</span>
            </article>
            <article class="admin-summary-card">
                <span class="admin-summary-label">Categories</span>
                <strong id="categoriesCounter">—</strong>
                <span class="admin-summary-note">Count will appear when connected</span>
            </article>
            <article class="admin-summary-card">
                <span class="admin-summary-label">Orders</span>
                <strong id="ordersCounter">—</strong>
                <span class="admin-summary-note">Order overview coming soon</span>
            </article>
            <article class="admin-summary-card">
                <span class="admin-summary-label">Users</span>
                <strong id="usersCounter">—</strong>
                <span class="admin-summary-note">User overview coming soon</span>
            </article>
        </section>

        <section class="admin-management">
            <div class="admin-section-heading">
                <div>
                    <p class="admin-eyebrow">Workspace</p>
                    <h2>Management</h2>
                </div>
                <p>Choose an area to work on.</p>
            </div>

            <div class="admin-management-grid">
                <article class="admin-management-card">
                    <div class="admin-card-icon" aria-hidden="true">P</div>
                    <div>
                        <h3>Products</h3>
                        <p>Review the dishes currently shown on the menu.</p>
                    </div>
                    <button type="button" class="admin-open-section" data-admin-section="products">Open products <span aria-hidden="true">→</span></button>
                </article>

                <article class="admin-management-card">
                    <div class="admin-card-icon" aria-hidden="true">C</div>
                    <div>
                        <h3>Categories</h3>
                        <p>Organise menu items into categories.</p>
                    </div>
                    <button type="button" class="admin-open-section" data-admin-section="categories">Open categories <span aria-hidden="true">→</span></button>
                </article>

                <article class="admin-management-card">
                    <div class="admin-card-icon" aria-hidden="true">O</div>
                    <div>
                        <h3>Orders</h3>
                        <p>Review customer orders and their status.</p>
                    </div>
                    <button type="button" class="admin-open-section" data-admin-section="orders">Open orders <span aria-hidden="true">→</span></button>
                </article>

                <article class="admin-management-card">
                    <div class="admin-card-icon" aria-hidden="true">U</div>
                    <div>
                        <h3>Users</h3>
                        <p>View the accounts registered on the site.</p>
                    </div>
                    <button type="button" class="admin-open-section" data-admin-section="users">Open users <span aria-hidden="true">→</span></button>
                </article>
            </div>
        </section>
    </div>

    <section class="admin-detail" id="admin-section-products" hidden>
        <button type="button" class="admin-back-button" data-admin-back>← Dashboard</button>
        <p class="admin-eyebrow">Management</p>
        <h1>Products</h1>
        <p id="products-message" class="admin-intro">Products will appear here.</p>
        <button type="button" class="admin-add-button" data-add="products">Add product</button>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="products-table-body"></tbody>
            </table>
        </div>
    </section>

    <section class="admin-detail" id="admin-section-categories" hidden>
        <button type="button" class="admin-back-button" data-admin-back>← Dashboard</button>
        <p class="admin-eyebrow">Management</p>
        <h1>Categories</h1>
        <p id="categories-message" class="admin-intro">Categories will appear here.</p>
        <button type="button" class="admin-add-button" data-add="categories">Add category</button>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody id="categories-table-body"></tbody>
            </table>
        </div>
    </section>

    <section class="admin-detail" id="admin-section-orders" hidden>
        <button type="button" class="admin-back-button" data-admin-back>← Dashboard</button>
        <p class="admin-eyebrow">Management</p>
        <h1>Orders</h1>
        <p id="orders-message" class="admin-intro">Orders will appear here.</p>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Payment</th><th>Actions</th></tr></thead>
                <tbody id="orders-table-body"></tbody>
            </table>
        </div>
    </section>

    <section class="admin-detail" id="admin-section-users" hidden>
        <button type="button" class="admin-back-button" data-admin-back>← Dashboard</button>
        <p class="admin-eyebrow">Management</p>
        <h1>Users</h1>
        <p id="users-message" class="admin-intro">Users will appear here.</p>
        <button type="button" class="admin-add-button" data-add="users">Add user</button>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Actions</th></tr></thead>
                <tbody id="users-table-body"></tbody>
            </table>
        </div>
    </section>
</main>
