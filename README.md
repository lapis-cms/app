# My site

Use this [Lapis CMS](https://lapis-cms.dev) starter to build a PHP site that clients can edit on the page. It uses SQLite by default. To use MySQL or PostgreSQL, [configure the database](https://lapis-cms.dev/docs/deploy#the-database) before setup.

## Start the site

Install PHP 8.5 or newer and Composer. From the project folder, run:

```bash
composer install
./lapis setup        # .env with a signing key, storage, vendor assets, the first account
```

Run `php -S localhost:8000 -t public/`. Open [the local sign-in page](http://localhost:8000/_lapis/login) with the account you created during setup. You should see the editor toolbar.

For a custom local domain or a live server, serve `public/` over HTTPS. Lapis checks the browser's `Sec-Fetch-*` headers, which require a secure origin.

## Where things are

- `pages/`: the routes. `index.php` is `/`, `[slug].php` any page made in the toolbar, `_404.php` the not-found page. Folders, `[param]` and `[...catchall]` work too.
- `components/`: `<x-layout>` and other components (`x-name.view.php`).
- `assets/`: CSS and JS, loaded through `importmap.php` (`./lapis importmap:require <package>`).
- `lapis.config.php`: language, global settings, page types.
- Add `data/` for your own tables, `forms/` for forms, `app/` for PHP classes when you need them.

`./lapis` lists the commands, and `./lapis doctor` checks a server before going live.

For coding agents: `.agents/skills/lapis/` is Lapis's skill, in the open Agent Skills format (`./lapis skill:install --force` after updating Lapis). The site's own notes for agents go in `AGENTS.md`.

The documentation: [lapis-cms.dev](https://lapis-cms.dev).
