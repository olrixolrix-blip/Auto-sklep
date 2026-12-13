<?php require 'auth.php'; if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); ?>
<!DOCTYPE html><html lang="pl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>AutoSklep | Panel</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header>
  <div class="heading"><div>
    <h1>🚘 AutoSklep</h1>
    <p>Panel zarządzania ofertą samochodów</p>
  </div>
  <div>Zalogowano: <strong><?= htmlspecialchars($_SESSION['login']) ?></strong> &nbsp; <a class="logout" href="logout.php">Wyloguj</a>
</div>
  </div>
</header>
<main>
  <section class="card">
    <h2 id="formTitle">Dodaj samochód</h2>
    <form id="carForm">
      <input type="hidden" id="id">
      <div class="grid">
        <label>Marka<select id="marka_id" required></select></label>
        <label>Model<input id="model" maxlength="120" required placeholder="np. Corolla"></label>
        <label>Rok produkcji<input id="rok" type="number" min="1900" max="2100" required></label>
        <label>Cena (PLN)<input id="cena" type="number" min="0" step="0.01" required></label>
        <label>Przebieg (km)<input id="przebieg" type="number" min="0" step="1" required></label>
        <label>Paliwo<select id="paliwo" required>
          <option>benzyna</option>
          <option>diesel</option>
          <option>hybryda</option>
          <option>elektryczny</option>
          <option>LPG</option></select>
        </label>
      </div>
      <label>Opis<textarea id="opis" rows="3"></textarea></label>
      <div class="actions"><button id="saveBtn" type="submit">Dodaj samochód</button>
        <button id="cancelBtn" class="secondary" type="button">Wyczyść</button>
      </div>
    </form>
  </section>
<section class="card">
  <div class="heading">
    <h2>Samochody w bazie <span id="count"></span></h2>
    <input id="search" type="search" placeholder="Szukaj marki lub modelu..." aria-label="Szukaj samochodu"></div>
  <p id="message" role="status" aria-live="polite"></p>
  <div class="tablewrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Samochód</th>
          <th>Rok</th>
          <th>Cena</th>
          <th>Przebieg</th>
          <th>Paliwo</th>
          <th>Akcje</th>
        </tr>
      </thead>
      <tbody id="rows"></tbody>
    </table>
  </div>
</section>
</main>
  <script>const CSRF_TOKEN = <?= json_encode($_SESSION['csrf_token']) ?>;</script>
<script src="assets/app.js"></script>
</body>
</html>
