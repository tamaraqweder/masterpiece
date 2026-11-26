<style>
    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: var(--nx-bg);
        color: var(--nx-text);
    }

    button {
        cursor: pointer;
    }

    img {
        max-width: 100%;
        height: auto;
    }

    button:focus-visible,
    a:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
        outline: 2px solid var(--nx-primary);
        outline-offset: 3px;
    }
</style>