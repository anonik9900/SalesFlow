<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Nome *</label>

        <input
            type="text"
            name="first_name"
            class="form-control"
            value="<?= htmlspecialchars($client['first_name'] ?? '') ?>"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Cognome *</label>

        <input
            type="text"
            name="last_name"
            class="form-control"
            value="<?= htmlspecialchars($client['last_name'] ?? '') ?>"
            required>

    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Telefono</label>

        <input
            type="text"
            name="phone"
            class="form-control"
            value="<?= htmlspecialchars($client['phone'] ?? '') ?>">

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Email</label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="<?= htmlspecialchars($client['email'] ?? '') ?>">

    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Codice Fiscale</label>

        <input
            type="text"
            name="fiscal_code"
            class="form-control"
            maxlength="16"
            value="<?= htmlspecialchars($client['fiscal_code'] ?? '') ?>">

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Partita IVA</label>

        <input
            type="text"
            name="vat_number"
            class="form-control"
            value="<?= htmlspecialchars($client['vat_number'] ?? '') ?>">

    </div>

</div>

<div class="row">

    <div class="col-md-8 mb-3">

        <label class="form-label">Indirizzo</label>

        <input
            type="text"
            name="address"
            class="form-control"
            value="<?= htmlspecialchars($client['address'] ?? '') ?>">

    </div>

    <div class="col-md-4 mb-3">

        <label class="form-label">Città</label>

        <input
            type="text"
            name="city"
            class="form-control"
            value="<?= htmlspecialchars($client['city'] ?? '') ?>">

    </div>

</div>

<div class="row">

    <div class="col-md-4 mb-3">

        <label class="form-label">CAP</label>

        <input
            type="text"
            name="zip_code"
            class="form-control"
            value="<?= htmlspecialchars($client['zip_code'] ?? '') ?>">

    </div>

    <div class="col-md-4 mb-3">

        <label class="form-label">Provincia</label>

        <input
            type="text"
            name="province"
            maxlength="2"
            class="form-control text-uppercase"
            value="<?= htmlspecialchars($client['province'] ?? '') ?>">

    </div>

    <div class="col-md-4 mb-3">

        <label class="form-label">Data di nascita</label>

        <input
            type="date"
            name="birth_date"
            class="form-control"
            value="<?= htmlspecialchars($client['birth_date'] ?? '') ?>">

    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Stato</label>

        <select
            name="status"
            class="form-select">

            <option value="Lead"
                <?= (($client['status'] ?? 'Lead') === 'Lead') ? 'selected' : '' ?>>
                Lead
            </option>

            <option value="Attivo"
                <?= (($client['status'] ?? '') === 'Attivo') ? 'selected' : '' ?>>
                Attivo
            </option>

            <option value="Sospeso"
                <?= (($client['status'] ?? '') === 'Sospeso') ? 'selected' : '' ?>>
                Sospeso
            </option>

        </select>

    </div>

</div>

<div class="mb-3">

    <label class="form-label">Note</label>

    <textarea
        name="notes"
        class="form-control"
        rows="5"><?= htmlspecialchars($client['notes'] ?? '') ?></textarea>

</div>