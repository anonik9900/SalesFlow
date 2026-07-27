<header class="topbar">

    <input
        class="search"
        placeholder="Cerca cliente...">

    <div class="user-area">

        <button class="notification">

            🔔

        </button>

        <div class="user">

            <div class="avatar">
                A
            </div>

            <div>

                <strong><?= htmlspecialchars($_SESSION["user"]["name"]) ?></strong>

                <small><?= ucfirst(htmlspecialchars($_SESSION["user"]["role"])) ?></small>

            </div>

        </div>

    </div>

</header>