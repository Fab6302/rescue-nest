# HTTP verification · CSE470

The workflow suite ran against Laravel 12.73.0 with PHP 8.4.29 on Windows, using both SQLite and a separate local MySQL Community Server 8.4.13.1. Each run used temporary storage and a new database. HTTP tests submit real forms with independent sessions and CSRF tokens. Screenshots, email delivery, production deployment, simultaneous racing clients and device-specific visual layout are outside this suite.

From the project folder, use python tests/workflows.py for SQLite. If PHP is not in runtime or PATH, set PHP_BIN first. For MySQL, create a separate empty database named nest_test_ followed by letters or digits. Set DB_CONNECTION=mysql, DB_DATABASE, DB_HOST, DB_PORT, DB_USERNAME and DB_PASSWORD in your process environment. Run python tests/workflows.py --mysql. Use an account limited to that test database. Use a new schema each run.

## SQLite

~~~text
PASS Accounts, guest redirect, role protection and demo switch
PASS 01 Pet photo, edit, file type and ownership
PASS 02 Pet filters and empty state
PASS 03 Pet-linked photo update and owner-only edit
PASS 04 Comment, attributed reply, edit and soft deletion
PASS 05 Unique, isolated saved items and unsave
PASS 06 Adoption listings, validation and withdrawal
PASS 07 Availability, age and area search
PASS 08 Request submission, withdrawal, duplicates and privacy
PASS 09 Private review, questions, reply, decline and single acceptance
PASS 10 Handover closes competing requests with an explanation
PASS 11 Shop creation and permissions
PASS 12 Product creation, nonnegative price and stock edit
PASS 13 Shop area search
PASS 14 Product search and numeric price bounds
PASS 15 Review uniqueness, rating range, recalculation and removal
PASS 16 Lost notice and edit
PASS 17 Found notice and closure
PASS 18 Notice filters and open defaults
PASS 19 Private sightings, clarification, review and reunion
PASS 20 Report privacy, dismissal, removal and status history
PASS Bonus rescue claim and completion
ALL PASSED sqlite
~~~

## MySQL

~~~text
PASS Accounts, guest redirect, role protection and demo switch
PASS 01 Pet photo, edit, file type and ownership
PASS 02 Pet filters and empty state
PASS 03 Pet-linked photo update and owner-only edit
PASS 04 Comment, attributed reply, edit and soft deletion
PASS 05 Unique, isolated saved items and unsave
PASS 06 Adoption listings, validation and withdrawal
PASS 07 Availability, age and area search
PASS 08 Request submission, withdrawal, duplicates and privacy
PASS 09 Private review, questions, reply, decline and single acceptance
PASS 10 Handover closes competing requests with an explanation
PASS 11 Shop creation and permissions
PASS 12 Product creation, nonnegative price and stock edit
PASS 13 Shop area search
PASS 14 Product search and numeric price bounds
PASS 15 Review uniqueness, rating range, recalculation and removal
PASS 16 Lost notice and edit
PASS 17 Found notice and closure
PASS 18 Notice filters and open defaults
PASS 19 Private sightings, clarification, review and reunion
PASS 20 Report privacy, dismissal, removal and status history
PASS Bonus rescue claim and completion
ALL PASSED mysql
~~~
