<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/users/listcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<?php $users = $users ?? []; ?>
<?php
  $totalUsers = count($users);
  $adminUsers = count(array_filter($users, fn($user) => strtolower((string)($user['role'] ?? 'user')) === 'admin'));
  $normalUsers = max(0, $totalUsers - $adminUsers);
?>
<div class="usr-page">
  <div class="usr-page__header">
    <div>
      <h1 class="usr-page__title">Users</h1>
      <p class="usr-page__subtitle">Review registered accounts and admin access.</p>
    </div>
    <div class="usr-page__meta">Total accounts: <?= $totalUsers ?></div>
  </div>

  <div class="usr-stats">
    <div class="usr-stat-card">
      <div class="usr-stat-card__label">Total Users</div>
      <div class="usr-stat-card__value"><?= $totalUsers ?></div>
      <div class="usr-stat-card__hint">All registered accounts</div>
    </div>
    <div class="usr-stat-card">
      <div class="usr-stat-card__label">Admins</div>
      <div class="usr-stat-card__value"><?= $adminUsers ?></div>
      <div class="usr-stat-card__hint">Full dashboard access</div>
    </div>
    <div class="usr-stat-card">
      <div class="usr-stat-card__label">Customers</div>
      <div class="usr-stat-card__value"><?= $normalUsers ?></div>
      <div class="usr-stat-card__hint">Standard user accounts</div>
    </div>
  </div>

  <div class="usr-table-card">
    <div class="usr-table-card__head">
      <div>
        <div class="usr-table-card__title">User Directory</div>
        <div class="usr-table-card__count" id="userCountLabel"><?= $totalUsers ?> users found</div>
      </div>
      <div class="usr-search-box">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/>
          <path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
        </svg>
        <input type="text" placeholder="Search users..." onkeyup="filterUsers(this.value)">
      </div>
    </div>

    <?php if (empty($users)): ?>
      <div class="usr-empty-state">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path stroke-linecap="round" d="M23 21v-2a4 4 0 00-3-3.87"/>
          <path stroke-linecap="round" d="M16 3.13a4 4 0 010 7.75"/>
        </svg>
        <p>No users found yet.</p>
      </div>
    <?php else: ?>
      <div class="usr-table-wrap">
        <table class="usr-table" id="userTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>User</th>
              <th>Role</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <?php
                $name = (string)($user['name'] ?? '-');
                $email = (string)($user['email'] ?? '-');
                $role = strtolower((string)($user['role'] ?? 'user'));
                $initial = strtoupper(substr($name, 0, 1)) ?: 'U';
              ?>
              <tr>
                <td><span class="usr-id-badge">#<?= (int)($user['id'] ?? 0) ?></span></td>
                <td>
                  <div class="usr-user-cell">
                    <div class="usr-avatar"><?= htmlspecialchars($initial) ?></div>
                    <div class="usr-user-meta">
                      <div class="usr-user-name"><?= htmlspecialchars($name) ?></div>
                      <div class="usr-user-email"><?= htmlspecialchars($email) ?></div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="usr-role-pill <?= $role === 'admin' ? 'usr-role-pill--admin' : 'usr-role-pill--user' ?>">
                    <?= ucfirst(htmlspecialchars($role)) ?>
                  </span>
                </td>
                <td class="usr-date-cell"><?= htmlspecialchars((string)($user['created_at'] ?? '-')) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
function filterUsers(query) {
  const rows = document.querySelectorAll('#userTable tbody tr');
  const q = query.toLowerCase().trim();
  let visible = 0;

  rows.forEach((row) => {
    const match = row.textContent.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });

  const label = document.getElementById('userCountLabel');
  if (label) {
    label.textContent = `${visible} users found`;
  }
}
</script>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>
