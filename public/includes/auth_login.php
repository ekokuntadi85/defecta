<div class="login-overlay">
  <div class="login-split">
    <!-- Left: Branding (desktop only) -->
    <div class="login-brand">
      <div class="brand-content">
        <div class="brand-icon">🏥</div>
        <h1 class="brand-name">Apotek Mentari<br>Farma Bondowoso</h1>
        <p class="brand-tagline">Sistem Monitoring Stok Defecta</p>
        <div class="brand-illustration">
          <span>💊</span><span>🏪</span><span>📊</span>
        </div>
      </div>
    </div>

    <!-- Right: Login Form -->
    <div class="login-panel">
      <div class="login-box">
        <h2 class="login-title">Akses Staf</h2>
        <p class="login-sub">Masukkan nama pengguna dan PIN Anda</p>
        <form id="loginForm">
          <select id="staffSelect" name="username" class="form-select" style="margin-bottom: 12px;" required>
            <?php foreach (get_staff_list() as $val => $label): ?>
              <option value="<?= htmlspecialchars($val) ?>" <?= $val === '' ? 'disabled selected' : '' ?>><?= htmlspecialchars($label) ?></option>
            <?php endforeach; ?>
          </select>
          <input type="password" id="pinInput" class="pin-input" placeholder="••••••" maxlength="6" minlength="6" autofocus>
          <button type="submit" class="btn btn-primary btn-login" id="btnLogin">Masuk</button>
        </form>
        <p class="login-version">v1.2.0</p>
      </div>
    </div>
  </div>
</div>
