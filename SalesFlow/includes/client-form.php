<div class="row">

    <div class="col-md-6 mb-3">
        <label>Nome *</label>

        <input
            type="text"
            name="first_name"
            class="form-control"
            value="<?= htmlspecialchars($client['first_name'] ?? '') ?>"
            required>
    </div>

    <div class="col-md-6 mb-3">

        <label>Cognome *</label>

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

        <label>Telefono</label>

        <input
            type="text"
            name="phone"
            class="form-control"
            value="<?= htmlspecialchars($client['phone'] ?? '') ?>">

    </div>

    <div class="col-md-6 mb-3">

        <label>Email</label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="<?= htmlspecialchars($client['email'] ?? '') ?>">

    </div>

</div>