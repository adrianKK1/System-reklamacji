        <form action="/logout" method="post">
            <input type="hidden" name="csrfToken" value="<?= $this->e($this->csrfToken()) ?>">
            <button class="topbar__link topbar__link--account" type="submit">Wyloguj (<?= $this->e($_SESSION['user_name'] ?? '') ?>)</button>
        </form>
