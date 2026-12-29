# RescueNest

CSE470 Software Engineering · Section 13 · Group 1 · Fall 2026

RescueNest is the implementation name of the PawConnect / PetConnect proposal. Laravel 12.73.0 serves Blade pages for pet profiles, community conversations, adoption, stores, products, missing animals and moderation. The original repository also includes a bonus rescue flow. The 20 assessed features exclude login and account management.

## Windows demo

1. Extract the complete Windows ZIP into a short path such as C:\RescueNest. Keep vendor, runtime and the rest of the folder together.
2. Double-click **Start RescueNest.cmd** and leave the terminal running. Open [the site](http://127.0.0.1:8470/) if the browser needs a refresh. Stop with Ctrl+C.
3. Open **VIVA.html** locally in Chrome. Its practice tabs work offline. The site links require the running server.
4. Open the whole rescue-nest folder in VS Code. Use Ctrl+P for a file and Ctrl+G for a line number. Save and refresh after an edit.

The first start creates a private app key and a new database at database/nest-demo.sqlite. A later start keeps edits. For a fresh practice run, extract a second copy into another folder and stop the first server before launching. The previous repository database is never used by the launcher.

Demo accounts are available only in the local sample build. Click **Demo accounts** to switch. The five sample emails are owner@nest.test, member@nest.test, shop@nest.test, rescuer@nest.test and mod@nest.test. Their local password is `NestDemo!470`. Use an incognito window for a second independent session. Use fictional information. Never put this demo on a public interface.

## Source checkout

Install PHP 8.2+ with mbstring, fileinfo, OpenSSL, PDO SQLite and PDO MySQL, and Composer 2. From a fresh checkout use PowerShell.

~~~powershell
New-Item -ItemType Directory -Force bootstrap/cache,storage/framework/cache/data,storage/framework/sessions,storage/framework/views,storage/logs,storage/app/community-photos
composer install
php setup.php
php -S 127.0.0.1:8470 -t public serve.php
~~~

For a standard MySQL installation, first create a new empty database named rescue_nest and a user limited to that database. In a fresh checkout after composer install, copy .env.example to .env, enter your own DB settings and run the following instead of setup.php.

~~~powershell
php artisan key:generate
php artisan migrate
php -S 127.0.0.1:8470 -t public serve.php
~~~

Use .\runtime\php.exe for php in the Windows bundle. On a separate local MySQL demo only, set NEST_DEMO=true before running php artisan rescue:demo on the empty migrated database. The demo command does not overwrite existing users. For ordinary accounts use registration. Assign an existing moderator locally with php artisan rescue:role moderator@example.com moderator. A local password recovery link goes to storage/logs/laravel.log. Configure a mail provider separately for delivery.

## Evidence and limits

See [the feature map](docs/SPRINTS.md), [original proposal](docs/SRS.txt), [class diagram](docs/CLASS-DIAGRAM.md) and [test evidence](docs/VERIFICATION.md). Test from the project root using Python 3.10+ with `python tests/workflows.py`. A local SQLite test database is created separately. Keep secrets, personal records and the Windows runtime out of Git. Review the supplied portraits and obtain permission before wider distribution. The test accounts, store stock and locations are examples.

The project builds on commit `f161fbd`, which already included models, controllers, views, a migration and sample media.

We used AI to help implement and test RescueNest’s core features and prepare the documentation.
